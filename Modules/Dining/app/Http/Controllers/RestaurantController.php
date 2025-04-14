<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\RestaurantImage;
use Modules\Dining\Models\RestaurantSchedule;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        $query = Restaurant::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('street_address', 'like', "%$search%")
                        ->orWhere('city', 'like', "%$search%")
                        ->orWhereHas('country', function ($q2) use ($search) {
                            $q2->where('name', 'like', "%$search%");
                        });
                });
            });

        $restaurants = $query->paginate($perPage);

        if (Auth::user()->isDiningAdmin()) {
            return redirect()->route('restaurant.management.show');
        }

        return view('dining::admin.restaurant.demo', [
            'pageType' => 'withHeader',
            'restaurants' => $restaurants,
            'perPage' => $perPage,
        ]);
    }

    /**
     *  Show the list of resources.
     */
    public function listBak(Request $request)
    {
        // Get input values and conver to lowercase
        $city = strtolower($request->get('city'));
        $limit = $request->get('limit', 12);
        $cityStripped = str_replace([' city', 'city of '], ['', ''], $city);


        $query = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])
            ->with(['vouchers', 'country:id,name'])
            ->isActive();
        //Apply filter on city if it is not empty
        $query->when($city, function ($q) use ($city, $cityStripped) {
            $q->where(function ($subQuery) use ($city, $cityStripped) {
                $subQuery->whereRaw("LOWER(city) LIKE ?", [$city])
                    ->orWhereRaw("LOWER(city) LIKE ?", [$cityStripped])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%{$city} city%"])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%city of {$city}%"]);
            });
        });

        // Transform vouchers for each restaurant
        $query->each(function ($restaurant) {
            $restaurant->setRelation('vouchers', $restaurant->vouchers->map(function ($voucher) {
                return [
                    "discount_type" => $voucher->discount_type,
                    "discount_value" => $voucher->discount_value,
                ];
            }));
        });

        // Paginate result and set return columns
        $restaurants = $query->paginate($limit);

        // If no results, fetch featured restaurants
        if ($restaurants->isEmpty()) {
            $restaurants = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])->where('is_featured', 1)
                ->where('is_active', true)
                ->with(['vouchers', 'country:id,name'])
                ->paginate($limit);
        }

        // Transform vouchers for each restaurant
        $restaurants->getCollection()->transform(function ($restaurant) {
            $restaurant->setRelation('vouchers', $restaurant->vouchers->map(function ($voucher) {
                return [
                    "discount_type" => $voucher->discount_type,
                    "discount_value" => $voucher->discount_value,
                ];
            }));
            return $restaurant;
        });

        return response()->json($restaurants);
    }

    public function list(Request $request)
    {
        // Get input values
        // $city = strtolower($request->get('city', ''));
        // $cityStripped = str_replace([' city', 'city of '], ['', ''], $city);
        $queryParam = strtolower($request->get('query', '')); // Use 'query' instead of 'city'
        $limit = $request->get('limit', 12);

        // Base query for active restaurants
        $query = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])
            ->with(['vouchers', 'country:id,name'])
            ->isActive();

        // Apply filters based on the query parameter
        if ($queryParam) {
            $query->where(function ($subQuery) use ($queryParam) {
                // 1. Exact match by name
                $subQuery->whereRaw("LOWER(name) = ?", [$queryParam])
                    // 2. Partial match by name using LIKE
                    ->orWhereRaw("LOWER(name) LIKE ?", ["%{$queryParam}%"])
                    // 3. Match by city using LIKE
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%{$queryParam}%"]);
            });
        }

        // Paginate result and set return columns
        $restaurants = $query->paginate($limit);

        // If no results, fetch featured restaurants
        // if ($restaurants->isEmpty() && !empty($city)) {
        //     $restaurants = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])
        //         ->where('is_featured', 1)
        //         ->where('is_active', true)
        //         ->with(['vouchers', 'country:id,name'])
        //         ->paginate($limit);
        // }

        // Transform vouchers for each restaurant
        $restaurants->getCollection()->transform(function ($restaurant) {
            $restaurant->setRelation('vouchers', $restaurant->vouchers->map(function ($voucher) {
                return [
                    "discount_type" => $voucher->discount_type,
                    "discount_value" => $voucher->discount_value,
                ];
            }));
            return $restaurant;
        });

        return response()->json($restaurants);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $franchises = Franchise::get();
        $countries = Country::get();

        return view('dining::admin.restaurant.create.index', [
            'pageType' => 'withHeader',
            'franchises' => $franchises,
            'countries' => $countries
        ]);
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $restaurant = Restaurant::create($data);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());
            $path = StorageService::storeToMultipleDisk($fileName, $file->get());

            // Store the image in the database
            RestaurantImage::create([
                'restaurant_id' => $restaurant->id,
                'path' => $path,
                'file_name' => basename($fileName), // Extract the file name without the directory
                'is_featured' => 1, // Additional images are not featured
            ]);
        }

        // Handle additional image uploads
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $file) {
                $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());
                $path = StorageService::storeToMultipleDisk($fileName, $file->get());

                // Store the image in the database
                RestaurantImage::create([
                    'restaurant_id' => $restaurant->id,
                    'path' => $path,
                    'file_name' => basename($fileName), // Extract the file name without the directory
                    'is_featured' => 0, // Additional images are not featured
                ]);
            }
        }
        

        // Insert schedules
        if (isset($data['days'])) {
            foreach ($data['days'] as $day) {
                $restaurant->schedules()->create([
                    'days' => $day,
                    'opening_times' => $data['opening_times'][$day] ?? null,
                    'closing_times' => $data['closing_times'][$day] ?? null,
                    'is_24_7' => $request->has('is_24_7') ? true : false,
                ]);
            }
        }

        return redirect()->route('restaurant.index');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->load(['menu.categories', 'images', 'vouchers', 'schedules', 'country']);

        $restaurant->menu->transform(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'capacity' => $menu->capacity,
                'description' => $menu->description,
                'categories' => $menu->categories->pluck('name')->toArray(),
            ];
        });

        return view('dining::client.restaurant', compact('restaurant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $restaurant = Restaurant::find($id);
        $franchises = Franchise::get();
        $countries = Country::get();
        $schedules = $restaurant->schedules;

        $featured_image = $restaurant->featuredImage->map(function ($image) {
            $image->imagePath = $image->path;
            return $image;
        });

        $restaurant_images = $restaurant->additionalImages->map(function ($image) {
            $image->imagePath = $image->path;
            return $image;
        });

        \Log::debug('Restaurant Images:', ['restaurant_images' => $restaurant_images]);

        return view('dining::admin.restaurant.edit.index', [
            'pageType' => 'withHeader',
            'restaurant' => $restaurant,
            'franchises' => $franchises,
            'countries' => $countries,
            'schedules' => $schedules,
            'featured_image' => $featured_image,
            'restaurant_images' => $restaurant_images
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->update($data);

        $removed_images = json_decode($data['remove_image'], true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($removed_images)) {
            RestaurantImage::whereIn('id', $removed_images)->delete();
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Get the current featured image
            $currentFeaturedImage = $restaurant->featuredImage();

            // Store the new featured image
            $file = $request->file('featured_image');
            $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());
            $path = StorageService::storeToMultipleDisk($fileName, $file->get());

            // Store the image in the database
            RestaurantImage::updateOrCreate(
                [
                    'id' => optional($currentFeaturedImage)->id, // Match by the current featured image's ID
                    'restaurant_id' => $restaurant->id, // Ensure it matches the restaurant ID
                ],
                [
                    'path' => $path,
                    'file_name' => basename($fileName),
                    'is_featured' => 1, // Ensure it is marked as featured
                ]
            );
        
        }

        // Handle additional image uploads
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $file) {
                $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());
                $path = StorageService::storeToMultipleDisk($fileName, $file->get());

                // Store the image in the database
                RestaurantImage::create([
                    'restaurant_id' => $restaurant->id,
                    'path' => $path,
                    'file_name' => basename($fileName), // Extract the file name without the directory
                    'is_featured' => 0, // Additional images are not featured
                ]);
            }
        }

        // Delete existing schedules
        $restaurant->schedules()->delete();

        // Insert new schedules
        if (isset($data['days'])) {
            foreach ($data['days'] as $day) {
                $restaurant->schedules()->create([
                    'days' => $day,
                    'opening_times' => $data['opening_times'][$day] ?? null,
                    'closing_times' => $data['closing_times'][$day] ?? null,
                    'is_24_7' => $request->has('is_24_7') ? true : false,
                ]);
            }
        }

        if (Auth::user()->isDiningAdmin()) {
            return redirect()->route('restaurant.management.show');
        }

        return redirect()->route('restaurant.index');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        Restaurant::destroy($id);

        return redirect()->route('restaurant.index');
    }

    /**
     * Activate the specified restaurant.
     */
    public function activate($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->activate();

        return redirect()->back();
    }

    /**
     * Deactivate the specified restaurant.
     */
    public function deactivate($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->deactivate();

        return redirect()->back();
    }

    public function restaurantDetails()
    {
        $id = Auth::user()->diningDetails()->restaurantId;

        $restaurant = Restaurant::find($id);
        $franchises = Franchise::get();
        $countries = Country::get();
        $schedules = $restaurant->schedules;
        $restaurant_images = $restaurant->images;

        return view('dining::admin.restaurant.myRestaurant', [
            'pageType' => 'withHeader',
            'restaurant' => $restaurant,
            'franchises' => $franchises,
            'countries' => $countries,
            'schedules' => $schedules,
            'restaurant_image' => $restaurant_images
        ]);
    }

    public function restaurantResource(Request $request)
    {
        // Get input values and convert to lowercase
        $city = strtolower($request->get('city'));
        $cityStripped = str_replace([' city', 'city of '], ['', ''], $city);
        $limit = $request->get('limit', null);
        $isFeatured = $request->get('featured') == 'true';
    
        // Base query for active restaurants
        $query = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])
            ->isActive();
    
        // Apply filter on city if it is provided
        if ($city) {
            $query->where(function ($subQuery) use ($city, $cityStripped) {
                $subQuery->whereRaw("LOWER(city) LIKE ?", [$city])
                    ->orWhereRaw("LOWER(city) LIKE ?", [$cityStripped])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%{$city} city%"])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%city of {$city}%"]);
            });
        }
    
        $restaurants = $limit ? $query->limit($limit)->get() : $query->get();
        \Log::debug('Restaurants:', ['restaurants' => $restaurants]);
    
        // If no results and 'featured' is requested, fetch featured restaurants
        if ($restaurants->isEmpty() && $isFeatured) {
            $featuredQuery = Restaurant::select(['id', 'name', 'street_address', 'city', 'image', 'country_id'])
                ->where('is_featured', 1)
                ->isActive();
    
            $restaurants = $limit ? $featuredQuery->limit($limit)->get() : $featuredQuery->get();
        }
    
        return response()->json($restaurants);
    }

    private function generateRestaurantFileName($restaurantName, $fileExtension)
    {
        // Sanitize and format the restaurant name
        $restaurantName = str_replace(' ', '_', strtolower($restaurantName));
    
        // Generate a unique file name
        $timestamp = now()->format('Y-m-d-H-i-s');
        $uniqueIdentifier = uniqid();
    
        // Add 'restaurants' as a prefix to the file name
        return "restaurants/{$restaurantName}-{$timestamp}-{$uniqueIdentifier}.{$fileExtension}";
    }
}
