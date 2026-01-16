<?php

namespace Modules\Tours\Livewire\Admin;

use App\Models\Merchant;
use App\Models\MerchantTermsAndCondition;
use App\Models\TravelPackage;
use App\Models\TravelRate;
use App\Models\Voucher;
use App\Models\VoucherExclusion;
use App\Models\VoucherImage;
use App\Models\VoucherInclusion;
use App\Services\StorageService;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\LaravelPackageTools\Package;
use App\Models\Content;
use App\Models\ContentTranslation;
use Modules\Preference\Models\Language;
use App\Services\GeminiTranslator;

class TourForm extends Component
{
    use WithFileUploads;

    public $id = null;

    public $category = null;

    public $subCategory = null;

    public $quantity = null;

    public $touristType = null;

    public $merchants = [];

    public $featured_image = [];

    public $merchant;

    public $transportation;

    public $accommodation;

    public $package_name;

    public $address;

    public $city;

    public $country;

    public $pax;

    public $price;

    public $masaya_points;

    public $description;

    public $latitude;

    public $longitude;

    public $validFrom;

    public $validTo;

    public $itinerary;

    public $custom_inclusions = null;

    public $custom_exclusions = null;

    public $removed_images = [];

    public $featured_image_url = [];

    public $additional_images = [];

    public $additional_images_url = [];

    public $voucherInclusions = [];

    public $voucherExclusions = [];

    public array $inclusions = [];

    public array $exclusions = [];

    public $terms_and_condition = '';

    public $tour_type = null;
    public $tour_category = null;
    public $tour_types = [
        ['value' => 'Group Tour', 'title' => 'Group Tour'],
        ['value' => 'Day Tour', 'title' => 'Day Tour'],
        ['value' => 'Activities', 'title' => 'Activities'],
    ];
    public $tour_categories = [
        ['value' => 'Adventure and Nature', 'title' => 'Adventure and Nature'],
        ['value' => 'Wellness and Spa', 'title' => 'Wellness and Spa'],
        ['value' => 'Day Tours', 'title' => 'Day Tours'],
        ['value' => 'Scenic Spot', 'title' => 'Scenic Spot'],
        ['value' => 'Water Sports & Activities', 'title' => 'Water Sports & Activities'],
    ];

    public $tabs = [
        ['index' => 0, 'value' => 'general', 'title' => 'General Information'],
        ['index' => 1, 'value' => 'demographic', 'title' => 'Demographic Information'],
        ['index' => 2, 'value' => 'accommodation_transportation', 'title' => 'Accommodation and Transportation'],
        ['index' => 3, 'value' => 'terms_and_condition', 'title' => 'Terms and Conditions'],
        ['index' => 4, 'value' => 'inclusion_exclusion', 'title' => 'Inclusion and Exclusion'],
    ];

    public $activeTab = 'general';

    public $higherActiveTab = 0;

    public $additional_images_temp;

    public $voucher;
    public $package;
    public $slug;
    public function mount($category = null, $subCategory = null, $touristType = null, $id = null)
    {
        $this->category = $category;
        $this->subCategory = $subCategory;
        $this->touristType = $touristType;

        if ($id) {
            $this->id = $id;
            $this->loadData();
        }

        $this->loadInclusions();
        $this->loadExclusions();
    }

    public function loadData()
    {
        $this->voucher = Voucher::find($this->id);

        if ($this->voucher) {
            $this->quantity = $this->voucher->quantity;
            $this->city = $this->voucher->city;
            $this->country = $this->voucher->country;
            $this->validFrom = $this->voucher->validFrom;
            $this->validTo = $this->voucher->validUntil;
            $this->pax = $this->voucher->noOfPax;
            $this->price = $this->voucher->price;
            $this->masaya_points = $this->voucher->masayaPoints;
            $this->package_name = $this->voucher->voucherName;
            $this->description = $this->voucher->description;
            $this->custom_inclusions = $this->voucher->custom_inclusions;
            $this->custom_exclusions = $this->voucher->custom_exclusions;

            $this->higherActiveTab = 3;
        }
        if ($this->voucher) {
            $this->package = TravelPackage::where('voucherId', $this->voucher->id)->first();
        }

        if ($this->package) {
            $this->merchant =  $this->package->merchantId;
            $this->touristType =  $this->package->touristCategory;
            $this->category =  $this->package->tourCategory;
            $this->subCategory =  $this->package->tourSubCategory;
            $this->accommodation =  $this->package->accommodation;
            $this->transportation =  $this->package->transportation;
            $this->itinerary =  $this->package->itinerary;
            $this->latitude =  $this->package->latitude;
            $this->longitude =  $this->package->longitude;
            $this->tour_type = $this->package->tour_type;
            $this->tour_category = $this->package->tour_category;
            $this->slug = $this->package->slug;

            $merchant = Merchant::with('merchantTermsAndConditions')->find($this->merchant);
            $this->terms_and_condition = $merchant->merchantTermsAndConditions->termsAndConditions ?? '';
        }

        $this->featured_image_url = $this->voucher->featured_image ?? [];
        $this->additional_images_url = $this->voucher->additional_images ?? [];
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab ?? 'general';
    }

    public function isTabActive($tab)
    {
        $tabIndex = $this->getTabIndex($tab);

        return $tabIndex <= $this->higherActiveTab;
    }

    public function next()
    {

        $currentPos = $this->getTabIndex();
        $tabs = $this->getTabs();
        $this->validateStep($tabs[$currentPos]);

        if ($currentPos !== false && isset($tabs[$currentPos + 1])) {
            $this->activeTab = $tabs[$currentPos + 1];
            if (! $this->id) {
                $this->higherActiveTab = $currentPos + 1;
            }
        }
    }

    public function updated($property, $value)
    {
        //dd("Updated: {$property} => {$value}");
    }
    public function back()
    {
        $currentPos = $this->getTabIndex();
        $tabs = $this->getTabs();

        if ($currentPos !== false && isset($tabs[$currentPos - 1])) {
            $this->activeTab = $tabs[$currentPos - 1];
        }
    }

    private function getTabIndex($tab = null)
    {
        return array_search($tab ?? $this->activeTab, $this->getTabs(), true);
    }

    private function getTabs()
    {
        return collect($this->tabs)->pluck('value')->toArray();
    }

    public function updatedAdditionalImages()
    {
        if ($this->additional_images_temp) {
            $this->additional_images = array_merge($this->additional_images_temp, $this->additional_images);
        }

        $this->additional_images_temp = $this->additional_images;
    }

    public function updatedFeaturedImage($value)
    {
        $this->featured_image = $value;
    }

    public function removeFeaturedImage()
    {

        $this->featured_image = [];
    }

    public function removeExistingFeaturedImages($id)
    {
        $this->removed_images[] = $id;
        $this->featured_image_url = $this->featured_image_url->reject(fn($item) => $item->id == $id)->values();
    }

    public function removeExistingAdditionalImages($id)
    {

        $this->additional_images_url = $this->additional_images_url->reject(fn($item) => $item->id == $id)->values();
        $this->removed_images[] = $id;
    }

    public function removeAdditionalImages($index)
    {

        unset($this->additional_images[$index]);
        $this->additional_images = array_values($this->additional_images);
    }

    public function removeImage($id)
    {
        $this->removed_images[] = $id;
    }

    public function changeAddress($event)
    {
        $this->address = $event;
    }

    public function changeCity($event)
    {
        $this->city = $event;
    }

    public function changeCountry($event)
    {
        $this->country = $event;
    }

    public function changeLat($event)
    {
        $this->latitude = $event;
    }

    public function changeLong($event)
    {
        $this->longitude = $event;
    }

    private function loadInclusions()
    {
        $this->voucherInclusions = VoucherInclusion::all();
    }

    private function loadExclusions()
    {
        $this->voucherExclusions = VoucherExclusion::all();
    }

    public function validateStep($tab)
    {

        switch ($tab) {
            case 'general':

                $rules = [
                    'merchant' => 'required|max:255',
                    'package_name' => 'required|string|max:255',
                    'pax' => 'required|integer|min:1',
                    'validFrom' => 'required',
                    'validTo' => 'required',
                    'price' => 'required|numeric|min:0',
                    'masaya_points' => 'required|integer|min:0',
                    'quantity' => 'required|integer|min:0',
                    'description' => 'required|string',
                    'itinerary' => 'required|string',
                    'slug' => ['nullable', 'string', 'max:255', 'unique:travelPackages,slug,' . ($this->package ? $this->package->id : ''), 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                ];

                $messages = [
                    'slug.unique' => 'This slug is already in use. Please choose another one.',
                    'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens (e.g. my-tour-package).',
                ];

                if (is_null($this->id)) {
                    $rules['featured_image'] = ['required', 'array', 'max:1'];
                    $rules['featured_image.*'] = ['max:5120'];

                    $rules['additional_images'] = ['required', 'array'];
                    $rules['additional_images.*'] = ['max:5120'];
                } else {

                    $rules['featured_image'] = ['nullable', 'array', 'max:1'];
                    $rules['featured_image.*'] = ['max:5120'];

                    $rules['additional_images'] = ['nullable', 'array'];
                    $rules['additional_images.*'] = ['max:5120'];
                }

                $this->validate($rules, $messages);


                break;

            case 'demographic':
                $rules = [
                    'address' => 'required|string|max:255',
                    // 'city' => 'required|string|max:255',
                    'country' => 'required|string|max:255',
                    'latitude' => 'required|',
                    'longitude' => 'required',
                ];

                $this->validate($rules);
                break;

            case 'accommodation_transportation':
                $rules = [
                    'transportation' => 'required|string',
                    'accommodation' => 'required|string',
                ];

                $this->validate($rules);
                break;

            case 'terms_and_condition':
                $rules = [
                    'terms_and_condition' => 'required|string|min:10',
                ];
                $this->validate($rules);
                break;

            case 'inclusion_exclusion':
                // $rules = [
                // 'inclusions' => 'array|min:1',
                // 'exclusions' => 'required|array|min:1',
                // ];
                // $this->validate($rules);

                $this->submit();
                break;
        }
    }

    public function submit()
    {
        if (empty($this->slug)) {
            $this->slug = \Illuminate\Support\Str::slug($this->package_name);
        }

        $originalSlug = $this->slug;
        $count = 1;
        while (\App\Models\TravelPackage::where('slug', $this->slug)->where('id', '!=', $this->package?->id)->exists()) {
            $this->slug = $originalSlug . '-' . $count++;
        }

        $this->validate([
            'slug' => ['nullable', 'string', 'max:255', 'unique:travelPackages,slug,' . ($this->package ? $this->package->id : ''), 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
        ]);

        if ($this->id) {
            $this->update();
        } else {
            $this->store();
        }
    }

    public function store()
    {

        $link = '/admin/tours' .
            ($this->category ? '/' . $this->category : '') .
            ($this->subCategory ? '/' . $this->subCategory : '') .
            ($this->touristType ? '/' . $this->touristType : '');

        DB::transaction(function () use ($link) {



            $voucherData = [
                'categoryId' => 2,
                'quantity' => $this->quantity,
                'city' => $this->city ?? '',
                'country' => $this->country,
                'validFrom' => $this->validFrom,
                'validUntil' => $this->validTo,
                'noOfPax' => $this->pax,
                'price' => $this->price,
                'masayaPoints' => $this->masaya_points,
                'voucherName' => $this->package_name,
                'description' => $this->description,
                'status' => 1,
                'custom_inclusions' => $this->custom_inclusions,
                'custom_exclusions' => $this->custom_exclusions,
                'terms_and_condition' => $this->terms_and_condition,
            ];

            $voucher = Voucher::create($voucherData);

            $voucher->packageInclusion()->delete();

            foreach ($this->inclusions as $inclusionId) {
                $voucher->packageInclusion()->create([
                    'voucherInclusionId' => $inclusionId,
                ]);
            }

            $voucher->packageExclusion()->delete();

            foreach ($this->exclusions as $exclusionId) {
                $voucher->packageExclusion()->create([
                    'voucherExclusionId' => $exclusionId,
                ]);
            }

            $packageData = [
                'voucherId' => $voucher->id,
                'merchantId' => $this->merchant,
                'type' => 'package',
                'touristCategory' => $this->touristType,
                'tourCategory' => $this->category,
                'tourSubCategory' => $this->subCategory,
                'accommodation' => $this->accommodation,
                'transportation' => $this->transportation,
                'itinerary' => $this->itinerary,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'tour_type' => $this->tour_type,
                'tour_category' => $this->tour_category,
                'slug' => $this->slug,
            ];

            $package = TravelPackage::create($packageData);
            if (!empty($this->terms_and_condition) && $this->merchant) {
                MerchantTermsAndCondition::Create([
                    'merchantId' => $this->merchant,
                    'termsAndConditions' => $this->terms_and_condition
                ]);
            }

            $period = CarbonPeriod::create($this->validFrom, $this->validTo);

            foreach ($period as $date) {
                TravelRate::updateOrCreate([
                    'travel_package_id' => $package->id,
                    'date' => $date->format('Y-m-d'),
                    'currency' => 'PHP',
                    'availability' => $this->quantity,
                    'contract_price' => null,
                    'markup_percentage' => null,
                    'selling_price' => $this->price,
                    'points' => $this->masaya_points,
                ]);
            }

            if (count($this->featured_image) > 0) {
                VoucherImage::where('voucherId', $voucher->id)->delete();
            }
            if (count($this->additional_images) > 0) {
                VoucherImage::where('voucherId', $voucher->id)->delete();
            }

            foreach ($this->featured_image as $image) {
                $fileName = $image->getClientOriginalName();
                $filePath = Voucher::IMAGE_COLLECTION . '/' . $fileName;

                $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                VoucherImage::create([
                    'voucherId' => $voucher->id,
                    'imagePath' => $savedPath,
                    'isPrimary' => 1,
                ]);
            }

            foreach ($this->additional_images as $image) {
                $fileName = $image->getClientOriginalName();
                $filePath = Voucher::IMAGE_COLLECTION . '/' . $fileName;

                $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                VoucherImage::create([
                    'voucherId' => $voucher->id,
                    'imagePath' => $savedPath,
                    'isPrimary' => 0,
                ]);
            }

            // Translation Logic
            $content = Content::create([
                'request_id' => $package->id,
                'request_type' => 'tour',
                'title' => $this->package_name,
                'description' => $this->description,
                'terms_and_conditions' => $this->terms_and_condition,
                'inclusions' => is_array($this->custom_inclusions) ? json_encode($this->custom_inclusions) : $this->custom_inclusions,
                'exclusions' => is_array($this->custom_exclusions) ? json_encode($this->custom_exclusions) : $this->custom_exclusions,
                'language' => 'en',
            ]);

            $languages = Language::where('is_active', 1)
                ->where('locale', '!=', 'en')
                ->get();

            foreach ($languages as $lang) {
                $translation = (new GeminiTranslator)->translateFields([
                    'title' => $content->title,
                    'description' => $content->description,
                    'terms_and_conditions' => $content->terms_and_conditions,
                    'inclusions' => $content->inclusions,
                    'exclusions' => $content->exclusions,
                ], $lang->name);

                ContentTranslation::create([
                    'content_id' => $content->id,
                    'language' => $lang->locale,
                    'title' => $translation['title'],
                    'description' => $translation['description'],
                    'terms_and_conditions' => $translation['terms_and_conditions'],
                    'inclusions' => $translation['inclusions'] ?? '',
                    'exclusions' => $translation['exclusions'] ?? '',
                ]);
            }

            session()->flash('success', 'Tour Package successfully created.!');
            return $this->redirect($link);
        });
    }
    public function update()
    {
        $link = '/admin/tours' .
            ($this->category ? '/' . $this->category : '') .
            ($this->subCategory ? '/' . $this->subCategory : '') .
            ($this->touristType ? '/' . $this->touristType : '');

        DB::transaction(function () use ($link) {

            $voucherData = [
                'categoryId' => 2,
                'quantity' => $this->quantity,
                'city' => $this->city ?? '',
                'country' => $this->country,
                'validFrom' => $this->validFrom,
                'validUntil' => $this->validTo,
                'noOfPax' => $this->pax,
                'price' => $this->price,
                'masayaPoints' => $this->masaya_points,
                'voucherName' => $this->package_name,
                'description' => $this->description,
                'status' => 1,
                'custom_inclusions' => $this->custom_inclusions,
                'custom_exclusions' => $this->custom_exclusions,
            ];

            $voucher = Voucher::find($this->id);
            if ($voucher) {
                $voucher->update($voucherData);

                $voucher->packageInclusion()->delete();

                foreach ($this->inclusions as $inclusionId) {
                    $voucher->packageInclusion()->create([
                        'voucherInclusionId' => $inclusionId,
                    ]);
                }

                $voucher->packageExclusion()->delete();

                foreach ($this->exclusions as $exclusionId) {
                    $voucher->packageExclusion()->create([
                        'voucherExclusionId' => $exclusionId,
                    ]);
                }
            }


            $packageData = [
                'voucherId' => $this->id,
                'merchantId' => $this->merchant,
                'type' => 'package',
                'touristCategory' => $this->touristType,
                'tourCategory' => $this->category,
                'tourSubCategory' => $this->subCategory,
                'accommodation' => $this->accommodation,
                'transportation' => $this->transportation,
                'itinerary' => $this->itinerary,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'tour_type' => $this->tour_type,
                'tour_category' => $this->tour_category,
                'slug' => $this->slug,
            ];

            $package = TravelPackage::find($this->package->id);

            $period = CarbonPeriod::create($this->validFrom, $this->validTo);

            foreach ($period as $date) {
                TravelRate::updateOrCreate(
                    [
                        'travel_package_id' => $package->id,
                        'date' => $date->format('Y-m-d'),
                    ],
                    [
                        'currency' => 'PHP',
                        'availability' => $this->quantity,
                        'contract_price' => null,
                        'markup_percentage' => null,
                        'selling_price' => $this->price,
                        'points' => $this->masaya_points,
                    ]
                );
            }

            if ($package) {
                $package->update($packageData);

                if (!empty($this->terms_and_condition) && $this->merchant) {
                    $terms = MerchantTermsAndCondition::where('merchantId', $this->merchant)->first();

                    if ($terms) {
                        $terms->update([
                            'termsAndConditions' => $this->terms_and_condition
                        ]);
                    } else {
                        MerchantTermsAndCondition::create([
                            'merchantId' => $this->merchant,
                            'termsAndConditions' => $this->terms_and_condition
                        ]);
                    }
                }

                if (count($this->featured_image) > 0) {
                    VoucherImage::where('voucherId', $voucher->id)->delete();
                }
                if (count($this->additional_images) > 0) {
                    VoucherImage::where('voucherId', $voucher->id)->delete();
                }

                foreach ($this->featured_image as $image) {
                    $fileName = $image->getClientOriginalName();
                    $filePath = Voucher::IMAGE_COLLECTION . '/' . $fileName;

                    $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                    VoucherImage::create([
                        'voucherId' => $voucher->id,
                        'imagePath' => $savedPath,
                        'isPrimary' => 1,
                    ]);
                }

                foreach ($this->additional_images as $image) {
                    $fileName = $image->getClientOriginalName();
                    $filePath = Voucher::IMAGE_COLLECTION . '/' . $fileName;

                    $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                    VoucherImage::create([
                        'voucherId' => $voucher->id,
                        'imagePath' => $savedPath,
                        'isPrimary' => 0,
                    ]);
                }
            }





            // Update Content and Translations
            $content = Content::where('request_id', $package->id)
                ->where('request_type', 'tour')
                ->first();

            if ($content) {
                $hasChanges = $content->title !== $this->package_name ||
                    $content->description !== $this->description ||
                    $content->terms_and_conditions !== $this->terms_and_condition ||
                    $content->inclusions !== (is_array($this->custom_inclusions) ? json_encode($this->custom_inclusions) : $this->custom_inclusions) ||
                    $content->exclusions !== (is_array($this->custom_exclusions) ? json_encode($this->custom_exclusions) : $this->custom_exclusions);

                if ($hasChanges) {
                    $content->update([
                        'title' => $this->package_name,
                        'description' => $this->description,
                        'terms_and_conditions' => $this->terms_and_condition,
                        'inclusions' => is_array($this->custom_inclusions) ? json_encode($this->custom_inclusions) : $this->custom_inclusions,
                        'exclusions' => is_array($this->custom_exclusions) ? json_encode($this->custom_exclusions) : $this->custom_exclusions,
                    ]);

                    $languages = Language::where('is_active', 1)
                        ->where('locale', '!=', 'en')
                        ->get();

                    foreach ($languages as $lang) {
                        $translation = (new GeminiTranslator)->translateFields([
                            'title' => $content->title,
                            'description' => $content->description,
                            'terms_and_conditions' => $content->terms_and_conditions,
                            'inclusions' => $content->inclusions,
                            'exclusions' => $content->exclusions,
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
                                'inclusions' => $translation['inclusions'] ?? '',
                                'exclusions' => $translation['exclusions'] ?? '',
                            ]
                        );
                    }
                }
            } else {
                $content = Content::create([
                    'request_id' => $package->id,
                    'request_type' => 'tour',
                    'title' => $this->package_name,
                    'description' => $this->description,
                    'terms_and_conditions' => $this->terms_and_condition,
                    'inclusions' => is_array($this->custom_inclusions) ? json_encode($this->custom_inclusions) : $this->custom_inclusions,
                    'exclusions' => is_array($this->custom_exclusions) ? json_encode($this->custom_exclusions) : $this->custom_exclusions,
                    'language' => 'en',
                ]);

                $languages = Language::where('is_active', 1)
                    ->where('locale', '!=', 'en')
                    ->get();

                foreach ($languages as $lang) {
                    $translation = (new GeminiTranslator)->translateFields([
                        'title' => $content->title,
                        'description' => $content->description,
                        'terms_and_conditions' => $content->terms_and_conditions,
                        'inclusions' => $content->inclusions,
                        'exclusions' => $content->exclusions,
                    ], $lang->name);

                    ContentTranslation::create([
                        'content_id' => $content->id,
                        'language' => $lang->locale,
                        'title' => $translation['title'],
                        'description' => $translation['description'],
                        'terms_and_conditions' => $translation['terms_and_conditions'],
                        'inclusions' => $translation['inclusions'] ?? '',
                        'exclusions' => $translation['exclusions'] ?? '',
                    ]);
                }
            }

            session()->flash('success', 'Tour Package successfully updated.!');

            return redirect($link);
        });
    }

    public function render()
    {
        $this->merchants = Merchant::options();

        return view('tours::livewire.admin.tour-form');
    }
}
