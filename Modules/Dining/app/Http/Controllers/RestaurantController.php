<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\ContentTranslation;
use App\Models\Country;
use App\Services\GeminiTranslator;
use App\Services\MasayaServices;
use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\RestaurantImage;
use Modules\Dining\Models\RestaurantSchedule;
use Intervention\Image\Laravel\Facades\Image;
use Modules\Preference\Models\Currency;
use Modules\Preference\Models\Language;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if user is authenticated on either guard
        if (!Auth::guard('admin')->check() && !Auth::guard('partner')->check()) {
            abort(401, 'Unauthorized access.');
        }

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

        $partnerUser = Auth::guard('partner')->user();
        if ($partnerUser) {
            $restaurantIds = $partnerUser->restaurants()->pluck('restaurant.id')->toArray();
            if (!empty($restaurantIds)) {
                $query->whereIn('id', $restaurantIds);
            }
        }

        $restaurants = $query->paginate($perPage);

        // if (Auth::guard('admin')->user()->hasRole(['Super Admin', 'Admin'])) {
        //     return redirect()->route('restaurant.management.show');
        // }

        return view('dining::admin.restaurant.index', [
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
                $voucher->name = (new \App\Services\MasayaServices)->translate($voucher->name, '');
            }));
            return $restaurant;
        });

        return response()->json($restaurants);
    }

    public function list(Request $request)
    {
        $queryParam = strtolower($request->get('query', '')); // Use 'query' instead of 'city'
        $limit = $request->get('limit', 12);
        $isPreferred = $request->get('preferred', null);

        // Base query for active restaurants
        $query = Restaurant::select(['id', 'slug', 'name', 'street_address', 'city', 'country_id'])->isActive();

        if (!empty($isPreferred)) $query->whereHas('vouchers');;

        // Apply filters based on the query parameter
        if ($queryParam) {
            $query->where(function ($subQuery) use ($queryParam) {
                $subQuery->whereRaw("LOWER(name) = ?", [$queryParam])
                    ->orWhereRaw("LOWER(name) LIKE ?", ["%{$queryParam}%"])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%{$queryParam}%"]);
            });
        }

        // Paginate result and set return columns
        $restaurants = $query->with([
            'vouchers:id,restaurant_id,discount_type,discount_value', // Limit voucher columns
            'country:id,name' // Limit country columns
        ])->paginate($limit);

        // Transform vouchers for each restaurant
        $restaurants->getCollection()->transform(function ($restaurant) {
            $restaurant->name = (new \App\Services\MasayaServices)->translate($restaurant->name, '');

            $restaurant->setRelation('vouchers', $restaurant->vouchers->map(function ($voucher) {
                $translatedName = (new \App\Services\MasayaServices)
                    ->translate($voucher->name, '');

                return [
                    "name" => $translatedName,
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
        // Generate slug if not present
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        // Ensure uniqueness
        $originalSlug = $data['slug'];
        $count = 1;
        while (Restaurant::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count++;
        }

        // dd($data);
        $restaurant = Restaurant::create($data);

        // If partner user, attach the restaurant to the manager
        if (Auth::guard('partner')->check()) {
            $manager = Auth::guard('partner')->user();
            if ($manager) {
                $manager->restaurants()->attach($restaurant->id);
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');

            $upload = $file;
            $image = Image::read($file);


            $originalWidth = $image->width();
            $originalHeight = $image->height();

            $image = $image->resize(
                intval($originalWidth * 0.5),
                intval($originalHeight * 0.5)
            );

            $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());

            $savedPath = StorageService::storeToMultipleDisk(
                $fileName,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            // Store the image in the database
            RestaurantImage::create([
                'restaurant_id' => $restaurant->id,
                'path' => $savedPath,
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

        $content = Content::create([
            'request_id' => $restaurant->id,
            'request_type' => 'restaurant',
            'title' => $restaurant->name,
            'description' => $restaurant->description,
            'terms_and_conditions' => $restaurant->termsAndConditions,
            'language' => 'en',
        ]);

        $languages = Language::where('is_active', 1)
            ->where('locale', '!=', 'en')
            ->get();

        foreach ($languages as $lang) {

            // Check translation cache
            $exists = ContentTranslation::where('content_id', $content->id)
                ->where('language', $lang->locale)
                ->first();

            if ($exists) {
                continue;
            }

            $translation = (new GeminiTranslator)->translateFields([
                'title' => $content->title,
                'description' => $content->description,
                'terms_and_conditions' => $content->terms_and_conditions,
            ], $lang->name);

            ContentTranslation::create([
                'content_id' => $content->id,
                'language' => $lang->locale,
                'title' => $translation['title'],
                'description' => $translation['description'],
                'terms_and_conditions' => $translation['terms_and_conditions'],
            ]);
        }


        // Redirect based on authenticated guard
        if (Auth::guard('partner')->check()) {
            return redirect()->route('partner.restaurant.index');
        } elseif (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.restaurant.index');
        }

        // Fallback redirect
        return redirect()->back()->with('success', 'Restaurant created successfully');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $masayaServices = app(\App\Services\MasayaServices::class);

        $restaurant = Restaurant::with([
            'vouchers' => fn($q) => $q->where('status', 1),
            'menu.categories',
            'images',
            'schedules',
            'country',
        ])->where('slug', $id)->orWhere('id', $id)->first();

        if (!$restaurant) {
            return redirect()->route('restaurant.index')
                ->with('error', 'Restaurant not found.');
        }

        // Images
        $restaurantImages = $restaurant->images
            ->map(fn($image) => [
                'id' => $image->id,
                'path' => getImageResource($image->path),
                'is_featured' => $image->is_featured,
            ])
            ->sortByDesc('is_featured')
            ->values();

        $restaurant->setRelation('restaurant_images', $restaurantImages);

        // Translate restaurant
        $restaurant->name = $masayaServices->translateContent('restaurant', $restaurant->id, 'title', $restaurant->name);
        $restaurant->description = $masayaServices->translateContent('restaurant', $restaurant->id, 'description', $restaurant->description);
        $restaurant->terms_and_conditions =
            $masayaServices->translateContent('restaurant', $restaurant->id, 'terms_and_conditions', $restaurant->terms_and_conditions);

        // Translate vouchers
        foreach ($restaurant->vouchers as $voucher) {
            $voucher->name = $masayaServices->translate($voucher->name, '');
        }

        // Transform menu
        $restaurant->menu = $restaurant->menu->transform(function ($menu) use ($masayaServices) {
            return [
                'id' => $menu->id,
                'name' => $masayaServices->translate($menu->name, ''),
                'price' => $menu->price,
                'image' => $menu->image,
                'capacity' => $menu->capacity,
                'description' => $masayaServices->translate($menu->description, ''),
                'categories' => $menu->categories->pluck('name')->toArray(),
            ];
        });

        // Currency conversion
        $currency = session('currency', 'PHP');

        if ($currency !== 'PHP') {
            foreach ($restaurant->vouchers as $voucher) {
                $voucher->selling_price =
                    $masayaServices->convertValue($voucher->selling_price, $currency);
            }

            foreach ($restaurant->menu as &$menu) {
                $menu['price'] =
                    $masayaServices->convertValue($menu['price'], $currency);
            }
        }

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

        $restaurant_image = $restaurant->featuredImage->map(function ($image) {
            $image->imagePath = $image->path;
            return $image;
        });

        $restaurant_images = $restaurant->additionalImages->map(function ($image) {
            $image->imagePath = $image->path;
            return $image;
        });

        return view('dining::admin.restaurant.edit.index', [
            'pageType' => 'withHeader',
            'restaurant' => $restaurant,
            'franchises' => $franchises,
            'countries' => $countries,
            'schedules' => $schedules,
            'restaurant_image' => $restaurant_image,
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

        // Generate slug if not present
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        // Ensure uniqueness excluding current restaurant
        $originalSlug = $data['slug'];
        $count = 1;
        while (Restaurant::where('slug', $data['slug'])->where('id', '!=', $id)->exists()) {
            $data['slug'] = $originalSlug . '-' . $count++;
        }
        $restaurant->update($data);

        // If partner user, sync the restaurant with the manager
        if (Auth::guard('partner')->check()) {
            $manager = Auth::guard('partner')->user();
            if ($manager) {
                $manager->restaurants()->syncWithoutDetaching([$restaurant->id]);
            }
        }

        $removed_images = json_decode($data['remove_image'], true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($removed_images)) {
            RestaurantImage::whereIn('id', $removed_images)->delete();
        }

        // Handle featured image uploads
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $upload = $file;
            $image = Image::read($file);


            $originalWidth = $image->width();
            $originalHeight = $image->height();

            $image = $image->resize(
                intval($originalWidth * 0.5),
                intval($originalHeight * 0.5)
            );

            $fileName = $this->generateRestaurantFileName($data['name'], $file->getClientOriginalExtension());

            $savedPath = StorageService::storeToMultipleDisk(
                $fileName,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            // Store the image in the database
            RestaurantImage::create([
                'restaurant_id' => $restaurant->id,
                'path' => $savedPath,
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

        // Delete existing schedules
        $restaurant->schedules()->delete();
        // dd($request->is_24_7);

        // Insert new schedules
        if (isset($data['days'])) {
            foreach ($data['days'] as $day) {
                $restaurant->schedules()->create([
                    'days' => $day,
                    'opening_times' => $data['opening_times'][$day] ?? null,
                    'closing_times' => $data['closing_times'][$day] ?? null,
                    'is_24_7' => $request->is_24_7 ? true : false,
                ]);
            }
        }

        $content = Content::where('request_id', $restaurant->id)
            ->where('request_type', 'restaurant')
            ->first();

        if ($content) {
            $hasChanges = $content->title !== $restaurant->name ||
                $content->description !== $restaurant->description ||
                $content->terms_and_conditions !== $restaurant->termsAndConditions;

            if ($hasChanges) {
                $content->update([
                    'title' => $restaurant->name,
                    'description' => $restaurant->description,
                    'terms_and_conditions' => $restaurant->termsAndConditions,
                ]);

                $languages = Language::where('is_active', 1)
                    ->where('locale', '!=', 'en')
                    ->get();

                foreach ($languages as $lang) {
                    $translation = (new GeminiTranslator)->translateFields([
                        'title' => $content->title,
                        'description' => $content->description,
                        'terms_and_conditions' => $content->terms_and_conditions,
                    ], $lang->name);

                    ContentTranslation::updateOrCreate(
                        [
                            'content_id' => $content->id,
                            'language' => $lang->locale,
                        ],
                        [
                            'title' => $translation['title'],
                            'description' => $translation['description'],
                            'terms_and_conditions' => $translation['terms_and_conditions'],
                        ]
                    );
                }
            }
        } else {
            $content = Content::create([
                'request_id' => $restaurant->id,
                'request_type' => 'restaurant',
                'title' => $restaurant->name,
                'description' => $restaurant->description,
                'terms_and_conditions' => $restaurant->termsAndConditions,
                'language' => 'en',
            ]);

            $languages = Language::where('is_active', 1)
                ->where('locale', '!=', 'en')
                ->get();

            foreach ($languages as $lang) {
                // Check translation cache - though create implies new usually, 
                // but following pattern
                $translation = (new GeminiTranslator)->translateFields([
                    'title' => $content->title,
                    'description' => $content->description,
                    'terms_and_conditions' => $content->terms_and_conditions,
                ], $lang->name);

                ContentTranslation::create([
                    'content_id' => $content->id,
                    'language' => $lang->locale,
                    'title' => $translation['title'],
                    'description' => $translation['description'],
                    'terms_and_conditions' => $translation['terms_and_conditions'],
                ]);
            }
        }

        // Redirect based on authenticated guard
        if (Auth::guard('partner')->check()) {
            return redirect()->route('partner.restaurant.index');
        } elseif (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.restaurant.index');
        }

        // Fallback redirect
        return redirect()->back()->with('success', 'Restaurant updated successfully');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        $restaurant = Restaurant::find($id);
        if (!$restaurant) return redirect()->back();

        // If partner user, detach the restaurant from the manager
        if (Auth::guard('partner')->check()) {
            $manager = Auth::guard('partner')->user();
            if ($manager) {
                $manager->restaurants()->detach($restaurant->id);
            }
        }

        $restaurant->delete();
        return redirect()->back();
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
        $adminUser = Auth::guard('admin')->user();
        if (!$adminUser || !$adminUser->restaurant()) {
            abort(403, 'Unauthorized access or no restaurant assigned.');
        }

        $id = $adminUser->restaurant()->id;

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
        $city = strtolower($request->get('city', null));
        $cityStripped = str_replace([' city', 'city of '], ['', ''], $city);
        $limit = $request->get('limit', null);
        // $isFeatured = $request->get('featured') == 'true'; // Commented out

        // Base query for active restaurants
        $query = Restaurant::select(['id', 'name', 'city'])->isActive();

        // Apply filter on city if it is provided
        if ($city) {
            $query->where(function ($subQuery) use ($city, $cityStripped) {
                $subQuery->whereRaw("LOWER(city) LIKE ?", [$city])
                    ->orWhereRaw("LOWER(city) LIKE ?", [$cityStripped])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%{$city} city%"])
                    ->orWhereRaw("LOWER(city) LIKE ?", ["%city of {$city}%"]);
            });
        }

        // Fetch restaurants with featuredImage relationship
        $restaurants = $limit
            ? $query->limit($limit)->with(['featuredImage'])->get()
            : $query->with(['featuredImage'])->get();

        // Transform restaurants to include restaurant_image
        $restaurants->transform(function ($restaurant) {
            // Access the first featured image from the collection
            $featuredImage = $restaurant->featuredImage->first(); // Get the first item if it's a collection

            // Set the restaurant_image field
            $restaurant->restaurant_image = $featuredImage
                ? getImageResource($featuredImage->path)
                : null;

            // Optionally remove the featuredImage relationship
            unset($restaurant->featuredImage);

            return $restaurant;
        });

        // If no results and 'featured' is requested, fetch featured restaurants
        // if ($restaurants->isEmpty() && $isFeatured) { // Commented out
        //     $featuredQuery = Restaurant::select(['id', 'name', 'city'])
        //         ->where('is_featured', 1)
        //         ->isActive();

        //     $restaurants = $limit
        //         ? $featuredQuery->limit($limit)->with(['featuredImage:path'])->get()
        //         : $featuredQuery->with(['featuredImage:path'])->get();

        //     // Transform featured restaurants to include restaurant_image
        //     $restaurants->transform(function ($restaurant) {
        //         $featuredImage = $restaurant->featuredImage->first(); // Get the first item if it's a collection
        //         $restaurant->restaurant_image = $featuredImage
        //             ? getImageResource($featuredImage->path)
        //             : null;
        //         unset($restaurant->featuredImage); // Optionally remove the featuredImage relationship
        //         return $restaurant;
        //     });
        // }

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


    public function setFeatured(Request $request, $id)
    {
        try {
            $restaurant = Restaurant::findOrFail($id);
            $restaurant->isFeatured = $request->is_featured;
            $restaurant->save();

            return response()->json([
                'success' => true,
                'message' => 'Restaurant featured status updated successfully',
                'is_featured' => $restaurant->isFeatured
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating featured status'
            ], 500);
        }
    }
}
