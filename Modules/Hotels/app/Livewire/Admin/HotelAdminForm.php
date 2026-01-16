<?php

namespace Modules\Hotels\Livewire\Admin;

use App\Models\ActionHistory;
use App\Models\CancellationPolicy;
use App\Models\Country;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelContactPerson;
use App\Models\HotelFacility;
use App\Models\HotelImage;
use App\Models\HotelPropertyType;
use App\Models\TermsAndConditions;
use App\Models\UserType;
use App\Services\StorageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use function Laravel\Prompts\select;
use Livewire\Attributes\Validate;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use App\Models\Content;
use App\Models\ContentTranslation;
use Modules\Preference\Models\Language;
use App\Services\GeminiTranslator;

class HotelAdminForm extends Component
{
    use WithFileUploads;

    public $id = null;
    public $propertyTypeId = '';
    public $hotelName;
    public $contactNumber;
    public $email;
    public $address;
    public $city;
    public $province;
    public $postal;
    public $country;
    public $starRating;
    public $contractExpiration;
    public $minimumRate;
    public $description;
    public $primaryImageIndex;
    public $hotelFacility = [];
    public $isHighlight;
    public $latitude = 14.5995;
    public $longitude = 120.9842;
    public $checkIn;
    public $checkOut;
    public $contactPeople;
    public $termsAndConditions;
    public $daysToCancel;
    public $isWithCancellationFee;
    public $cancellationFee;
    public $isRefundable;
    public $refund;
    public $policy;
    public $slug;


    // Contact People Fields
    public $contactPeople_firstName;
    public $contactPeople_lastName;
    public $contactPeople_contactNumber;
    public $contactPeople_designation;
    public $contactPeople_email;
    public $contactPeople_userType;

    // Image Fields
    public $featured_image = [];
    public $removed_images = [];
    public $featured_image_url = [];
    public $additional_images = [];
    public $additional_images_url = [];
    public $contract = [];
    public $contract_url = [];


    public $tabs = [
        ['index' => 0, 'value' => 'general', 'title' => 'General Information'],
        ['index' => 1, 'value' => 'demographic', 'title' => 'Demographic Information'],
        ['index' => 2, 'value' => 'affiliation', 'title' => 'Affiliation'],
        ['index' => 3, 'value' => 'contact', 'title' => 'Property Contact'],
        ['index' => 4, 'value' => 'policies', 'title' => 'Policies'],
        ['index' => 5, 'value' => 'facilities', 'title' => 'Facilities'],
    ];

    public $propertyTypes;
    public $countries = [];
    public $userTypes = [];
    public $categories = [];
    public $facilities = [];

    public $activeTab = 'general';
    public $higherActiveTab = 0;
    public $additional_images_temp;

    public function mount($hotel = null)
    {
        $this->propertyTypes = HotelPropertyType::all();
        $this->countries = Country::orderBy('name')->get();
        $this->userTypes = UserType::all();
        $this->categories = FacilityCategory::with('facilities')->where('status', 'active')->get();
        //        $this->facilities = Facility::with('category')->get();

        if ($hotel) {
            $this->id = $hotel->id;
            $this->slug = $hotel->slug;
            $this->hotelName = $hotel->hotelName;
            $this->propertyTypeId = $hotel->propertyTypeId ?? '';
            $this->contactNumber = $hotel->contactNumber ?? '';
            $this->email = $hotel->email ?? '';
            $this->address = $hotel->address ?? '';
            $this->city = $hotel->city ?? '';
            $this->province = $hotel->province ?? '';
            $this->postal = $hotel->postal ?? '';
            $this->country = $hotel->country ?? '';
            $this->starRating = $hotel->starRating ?? '';
            $this->contractExpiration = $hotel->contractExpiration ?? '';
            $this->minimumRate = $hotel->minimumRate ?? '';
            $this->description = $hotel->description ?? '';
            $this->primaryImageIndex = $hotel->primaryImageIndex ?? '';
            $this->hotelFacility = collect($hotel->hotelFacility)->pluck('facilityId')->map(fn($id) => (string) $id)->toArray();
            $this->isHighlight = $hotel->isHighlight ?? '';
            $this->latitude = $hotel->latitude ?? '14.5995';
            $this->longitude = $hotel->longitude ?? '120.9842';
            $this->checkIn = $hotel->checkIn ?? '';
            $this->checkOut = $hotel->checkOut ?? '';
            $this->contract_url = $hotel->contract ?? '';

            // Contact People Fields
            if (count($hotel->termsAndConditions)) {
                $terms =  $hotel->termsAndConditions[0];
                $this->termsAndConditions = $terms->termsAndConditions ?? '';
            }
            if (count($hotel->cancellation)) {
                $cancellation =  $hotel->cancellation[0];
                $this->daysToCancel = $cancellation->daysToCancel ?? '';
                $this->isWithCancellationFee = $cancellation->isWithCancellationFee ?? '';
                $this->cancellationFee = $cancellation->cancellationFee ?? '';
                $this->isRefundable = $cancellation->isRefundable ?? '';
                $this->refund = $cancellation->refund ?? '';
                $this->policy = $cancellation->policy ?? '';
            }
            if (count($hotel->contactPerson)) {
                $contactPerson = $hotel->contactPerson[0];
                $this->contactPeople_firstName = $contactPerson->firstName ?? '';
                $this->contactPeople_lastName = $contactPerson->lastName ?? '';
                $this->contactPeople_contactNumber = $contactPerson->contactNumber ?? '';
                $this->contactPeople_designation = $contactPerson->designation ?? '';
                $this->contactPeople_email = $contactPerson->email ?? '';
                $this->contactPeople_userType = 2;
            }
            $this->featured_image_url = $hotel->featured_image ?? [];
            $this->additional_images_url = $hotel->additional_images ?? [];

            $this->higherActiveTab = 5;
        }
    }

    public function render()
    {
        return view('hotels::livewire.admin.hotel-admin-form');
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
        $this->persistData();

        if ($currentPos !== false && isset($tabs[$currentPos + 1])) {
            $this->activeTab = $tabs[$currentPos + 1];
            if (!$this->id) {
                $this->higherActiveTab = $currentPos + 1;
            }
        }
    }

    public function validateStep($tab)
    {

        switch ($tab) {
            case 'general': {
                    // $rules = [
                    //     'propertyTypeId' => ['required', 'integer', 'exists:hotelPropertyTypes,id'],
                    //     'hotelName' => ['required', 'string', 'max:255'],
                    //     'contactNumber' => ['required', 'string', 'max:20'],
                    //     'email' => ['required', 'email', 'max:255'],
                    //     'minimumRate' => ['required', 'numeric', 'min:0'],
                    //     'description' => ['required', 'string'],
                    //     'featured_image' => ['array',  'max:1', 'required_if:id,null'],
                    //     'featured_image.*' => ['image', 'max:2048'],
                    //     'additional_images.*' => ['image', 'max:2048'],
                    //     'additional_images' => ['array',  'required_if:id,null'],
                    // ];

                    // $messages = [
                    //     'featured_image.required_if' => 'The featured image is required.',
                    //     'additional_images.required_if' => 'The featured image is required.',
                    // ];

                    // $this->validate($rules, $messages);

                    $this->validate(
                        [
                            'propertyTypeId'        => ['required', 'integer', 'exists:hotelPropertyTypes,id'],
                            'hotelName'             => ['required', 'string', 'max:255'],
                            'contactNumber'         => ['required', 'string', 'max:20'],
                            'email'                 => ['required', 'email', 'max:255'],
                            'minimumRate'           => ['required', 'numeric', 'min:0'],
                            'description'           => ['required', 'string'],
                            'slug'                  => ['nullable', 'string', 'max:255', 'unique:hotels,slug,' . $this->id, 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],

                            'featured_image'        => ['array', 'max:1', 'required_without:id'],
                            'featured_image.*'      => ['image', 'max:2048'],

                            'additional_images'     => ['array', 'required_without:id'],
                            'additional_images.*'   => ['image', 'max:2048'],
                        ],
                        [
                            'featured_image.required_without' => 'A featured image is required.',
                            'featured_image.*.image'          => 'The featured image must be an image file.',
                            'featured_image.*.max'            => 'The featured image must not exceed 2MB.',

                            'additional_images.required_without' => 'At least one additional image is required.',
                            'additional_images.*.image'          => 'Each additional image must be an image file.',
                            'additional_images.*.max'            => 'Each additional image must not exceed 2MB.',
                            'slug.regex'                         => 'The slug format is invalid. Only lowercase alphanumeric characters and dashes are allowed, and it cannot start or end with a dash.',
                        ]
                    );


                    break;
                }
            case 'demographic': {
                    $this->validate([
                        'address' => ['required', 'string', 'max:255'],
                        'city' => ['required', 'string', 'max:255'],
                        'province' => ['nullable', 'string', 'max:255'],
                        'postal' => ['nullable', 'string', 'max:20'],
                        'country' => ['required'],
                    ]);

                    break;
                }
            case 'affiliation': {
                    $this->validate([
                        'starRating' => ['required'],
                        'contractExpiration' => ['required'],
                        'contract' => ['required_if:id,null'],
                        'contract.*' => ['required', 'file', 'max:2048'],
                    ]);
                    break;
                }
            case 'contact': {
                    $this->validate([
                        'contactPeople_firstName' => ['required'],
                        'contactPeople_lastName' => ['required'],
                        'contactPeople_contactNumber' => ['required'],
                        'contactPeople_email' => ['required'],
                        'contactPeople_userType' => ['nullable'],
                    ]);
                    break;
                }
            case 'policies': {
                    $this->validate([
                        'daysToCancel' => ['required', 'min:0'],
                        'isWithCancellationFee' => ['required'],
                        'cancellationFee' => ['required_if:isWithCancellationFee,true', 'min:0'],
                        'isRefundable' => ['required', 'boolean'],
                        'refund' => ['required_if:isRefundable,true', 'min:0',],
                    ]);
                    break;
                }
            case 'facilities': {
                    $this->validate([
                        'checkIn' => ['required'],
                        'checkOut' => ['required'],
                        'hotelFacility' => ['nullable'],
                    ]);

                    $this->submit();
                    break;
                }
        }
    }

    public function submit()
    {
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->hotelName ?? '');
        }

        $originalSlug = $this->slug;
        $count = 1;
        while (Hotel::where('slug', $this->slug)->where('id', '!=', $this->id)->exists()) {
            $this->slug = $originalSlug . '-' . $count++;
        }

        $this->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:hotels,slug,' . $this->id, 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
        ]);

        $data = [
            'propertyTypeId' => !empty($this->propertyTypeId) ? $this->propertyTypeId : $this->propertyTypes->first()->id,
            'slug' => $this->slug ?: Str::slug($this->hotelName ?? ''),
            'hotelName' => $this->hotelName ?? '',
            'contactNumber' => $this->contactNumber ?? '',
            'email' => $this->email ?? '',
            'minimumRate' => $this->minimumRate ?? 0,
            'description' => $this->description ?? '',
            'address' => $this->address ?? '',
            'city' => $this->city ?? '',
            'province' => $this->province ?? '',
            'postal' => $this->postal ?? '',
            'country' => $this->country ?? '',
            'latitude' => $this->latitude ?? 0,
            'longitude' => $this->longitude ?? 0,
            'starRating' => $this->starRating ?? 1,
            'contractExpiration' => $this->contractExpiration ?? '',
            'daysToCancel' => $this->daysToCancel ?? '',
            'isWithCancellationFee' => $this->isWithCancellationFee ?? 0,
            'cancellationFee' => $this->cancellationFee,
            'isRefundable' => $this->isRefundable,
            'contract' => '',
            'refund' => $this->refund ?? 0,
            'checkIn' => $this->checkIn ?? '',
            'checkOut' => $this->checkOut ?? '',
            'hotelFacility' => $this->hotelFacility ?? [],
        ];

        if ($this->id) {
            $this->updateData($data);
            session()->flash('success', 'Hotel successfully updated.!');
        } else {
            $this->storeData($data);
            session()->flash('success', 'Hotel successfully created!');
        }
        return redirect()->to('/hotel');
    }

    public function persistData()
    {
        $data = [
            'propertyTypeId' => !empty($this->propertyTypeId) ? $this->propertyTypeId : $this->propertyTypes->first()->id,
            'slug' => $this->slug ?: Str::slug($this->hotelName ?? ''),
            'hotelName' => $this->hotelName ?? '',
            'contactNumber' => $this->contactNumber ?? '',
            'email' => $this->email ?? '',
            'minimumRate' => $this->minimumRate ?? 0,
            'description' => $this->description ?? '',
            'address' => $this->address ?? '',
            'city' => $this->city ?? '',
            'province' => $this->province ?? '',
            'country' => $this->country ?? '',
            'latitude' => $this->latitude ?? 0,
            'longitude' => $this->longitude ?? 0,
            'starRating' => $this->starRating ?? 1,
            'contractExpiration' => $this->contractExpiration ?? '',
            'daysToCancel' => $this->daysToCancel ?? '',
            'isWithCancellationFee' => $this->isWithCancellationFee ?? 0,
            'cancellationFee' => $this->cancellationFee,
            'isRefundable' => $this->isRefundable,
            'contract' => '',
            'refund' => $this->refund ?? 0,
            'checkIn' => $this->checkIn ?? '',
            'checkOut' => $this->checkOut ?? '',
            'hotelFacility' => $this->hotelFacility ?? [],
        ];

        if ($this->id) {
            $this->updateData($data);
        } else {
            $this->storeData($data);

            // Refresh the component state with the newly stored hotel ID
            $hotel = Hotel::where('hotelName', $this->hotelName)->latest()->first();
            $this->id = $hotel?->id ?? null;
        }
    }


    public function storeData($data)
    {
        try {
            DB::transaction(function () use ($data) {

                // Save contract into storage
                if (is_array($this->contract) && count($this->contract) > 0) {
                    $fileName = $this->contract[0]->getClientOriginalName();
                    $filePath = 'hotel_contracts/' . $fileName;
                    $data['contract'] =  StorageService::storeToMultipleDisk($filePath, $this->contract[0]->get());
                }

                $hotel = Hotel::create($data);
                $this->id = $hotel->id;

                if (count($this->featured_image)) {
                    foreach ($this->featured_image as $image) {
                        $fileName = $image->getClientOriginalName();
                        $filePath = 'hotel_images/' . $fileName;

                        $upload = $image;
                        $image = Image::read($image);


                        $originalWidth = $image->width();
                        $originalHeight = $image->height();

                        $image = $image->resize(
                            intval($originalWidth * 0.5),
                            intval($originalHeight * 0.5)
                        );

                        $savedPath = StorageService::storeToMultipleDisk(
                            $filePath,
                            $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                        );

                        HotelImage::firstOrCreate([
                            'hotelId' => $hotel->id,
                            'imagePath' => $savedPath,
                            'isPrimary' => 1,
                        ]);
                    }
                }

                if (count($this->additional_images)) {
                    logger($this->additional_images);
                    foreach ($this->additional_images as $image) {
                        $fileName = $image->getClientOriginalName();
                        $filePath = 'hotel_images/' . $fileName;

                        $upload = $image;
                        $image = Image::read($image);


                        $originalWidth = $image->width();
                        $originalHeight = $image->height();

                        $image = $image->resize(
                            intval($originalWidth * 0.5),
                            intval($originalHeight * 0.5)
                        );

                        $savedPath = StorageService::storeToMultipleDisk(
                            $filePath,
                            $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                        );

                        HotelImage::firstOrCreate([
                            'hotelId' => $hotel->id,
                            'imagePath' => $savedPath,
                            'isPrimary' => 0,
                        ]);
                    }
                }

                if ($this->hotelFacility) {
                    HotelFacility::where('id', $hotel->id)->delete();
                    foreach ($this->hotelFacility as $facility_id) {
                        HotelFacility::create([
                            'hotelId' => $hotel->id,
                            'facilityId' => (int)$facility_id,
                        ]);
                    }
                }

                if ($this->contactPeople_firstName) {
                    HotelContactPerson::updateOrCreate(['hotelId' => $hotel->id], [
                        'hotelId' => $hotel->id,
                        'firstName' => $this->contactPeople_firstName,
                        'lastName' => $this->contactPeople_lastName,
                        'email' => $this->contactPeople_email,
                        'contactNumber' => $this->contactPeople_contactNumber,
                        'designation' => $this->contactPeople_designation,
                    ]);
                }

                if ($this->daysToCancel !== null) {
                    CancellationPolicy::updateOrCreate(['hotelId' => $hotel->id], [
                        'hotelId' => $hotel->id,
                        'daysToCancel' => $this->daysToCancel,
                        'isWithCancellationFee' => $this->isWithCancellationFee,
                        'cancellationFee' => $this->cancellationFee ?? 0,
                        'isRefundable' => $this->isRefundable,
                        'refund' => $this->refund ?? 0,
                        'policy' => $this->policy,
                    ]);
                }

                if ($this->termsAndConditions) {
                    TermsAndConditions::updateOrCreate(['hotelId' => $hotel->id], [
                        'hotelId' => $hotel->id,
                        'title' => $hotel->hotelName,
                        'termsAndConditions' => $this->termsAndConditions,
                        'status' => 1,
                    ]);
                }

                // Translation Logic
                $content = Content::create([
                    'request_id' => $hotel->id,
                    'request_type' => 'hotel',
                    'title' => $hotel->hotelName,
                    'description' => $hotel->description,
                    'terms_and_conditions' => $this->termsAndConditions ?: '',
                    'cancellation_policy' => $this->policy ?: '',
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
                        'cancellation_policy' => $content->cancellation_policy,
                    ], $lang->name);

                    ContentTranslation::create([
                        'content_id' => $content->id,
                        'language' => $lang->locale,
                        'title' => $translation['title'],
                        'description' => $translation['description'],
                        'terms_and_conditions' => $translation['terms_and_conditions'],
                        'cancellation_policy' => $translation['cancellation_policy'] ?? '',
                    ]);
                }
            });
        } catch (\Throwable $e) {

            // Log everything including stack trace
            \Log::error('Hotel StoreData Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Optionally show message to user
            session()->flash('error', 'Something went wrong while saving the hotel. Check logs.');

            throw $e; // rethrow if you want Livewire to show errors
        }
    }
    public function updateData($data)
    {
        DB::transaction(function () use ($data) {
            $hotel = Hotel::find($this->id);
            $hotel->update($data);

            // Save contract into storage
            if (is_array($this->contract) && count($this->contract) > 0) {
                StorageService::storeToMultipleDisk($data['contract'], $this->contract[0]->get());
            }

            if ($this->removed_images) {
                HotelImage::whereIn('id', $this->removed_images)->delete();
            }


            if ($this->featured_image) {
                HotelImage::where('hotelId', $hotel->id)
                    ->where('isPrimary', 1)
                    ->delete();

                foreach ($this->featured_image as $image) {
                    $fileName = $image->getClientOriginalName();
                    $filePath = 'hotel_images/' . $fileName;

                    $upload = $image;
                    $image = Image::read($image);


                    $originalWidth = $image->width();
                    $originalHeight = $image->height();

                    $image = $image->resize(
                        intval($originalWidth * 0.5),
                        intval($originalHeight * 0.5)
                    );

                    $savedPath = StorageService::storeToMultipleDisk(
                        $filePath,
                        $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                    );

                    HotelImage::firstOrCreate([
                        'hotelId' => $hotel->id,
                        'imagePath' => $savedPath,
                        'isPrimary' => 1,
                    ]);
                }
            }

            if ($this->additional_images) {
                foreach ($this->additional_images as $image) {
                    $fileName = $image->getClientOriginalName();
                    $filePath = 'hotel_images/' . $fileName;

                    $upload = $image;
                    $image = Image::read($image);


                    $originalWidth = $image->width();
                    $originalHeight = $image->height();

                    $image = $image->resize(
                        intval($originalWidth * 0.5),
                        intval($originalHeight * 0.5)
                    );

                    $savedPath = StorageService::storeToMultipleDisk(
                        $filePath,
                        $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                    );

                    HotelImage::firstOrCreate([
                        'hotelId' => $hotel->id,
                        'imagePath' => $savedPath,
                        'isPrimary' => 0,
                    ]);
                }
            }

            HotelFacility::where('hotelId', $hotel->id)->delete();
            foreach ($this->hotelFacility as $facility_id) {

                HotelFacility::create([
                    'hotelId' => $hotel->id,
                    'facilityId' => (int)$facility_id,
                ]);
            }

            if ($this->contactPeople_firstName) {
                HotelContactPerson::updateOrCreate(['hotelId' => $hotel->id], [
                    'hotelId' => $hotel->id,
                    'firstName' => $this->contactPeople_firstName,
                    'lastName' => $this->contactPeople_lastName,
                    'email' => $this->contactPeople_email,
                    'contactNumber' => $this->contactPeople_contactNumber,
                    'designation' => $this->contactPeople_designation,
                ]);
            }

            if ($this->daysToCancel !== null) {
                CancellationPolicy::updateOrCreate(['hotelId' => $hotel->id], [
                    'hotelId' => $hotel->id,
                    'daysToCancel' => $this->daysToCancel,
                    'isWithCancellationFee' => $this->isWithCancellationFee,
                    'cancellationFee' => $this->cancellationFee ?? 0,
                    'isRefundable' => $this->isRefundable,
                    'refund' => $this->refund ?? 0,
                    'policy' => $this->policy,
                ]);
            }

            if ($this->termsAndConditions) {
                TermsAndConditions::updateOrCreate(['hotelId' => $hotel->id], [
                    'hotelId' => $hotel->id,
                    'title' => $hotel->hotelName,
                    'termsAndConditions' => $this->termsAndConditions,
                    'status' => 1,
                ]);
            }

            // Update Content and Translations
            $content = Content::where('request_id', $hotel->id)
                ->where('request_type', 'hotel')
                ->first();

            if ($content) {
                $hasChanges = $content->title !== $hotel->hotelName ||
                    $content->description !== $hotel->description ||
                    $content->terms_and_conditions !== ($this->termsAndConditions ?: '') ||
                    $content->cancellation_policy !== ($this->policy ?: '');

                if ($hasChanges) {
                    $content->update([
                        'title' => $hotel->hotelName,
                        'description' => $hotel->description,
                        'terms_and_conditions' => $this->termsAndConditions ?: '',
                        'cancellation_policy' => $this->policy ?: '',
                    ]);

                    $languages = Language::where('is_active', 1)
                        ->where('locale', '!=', 'en')
                        ->get();

                    foreach ($languages as $lang) {
                        $translation = (new GeminiTranslator)->translateFields([
                            'title' => $content->title,
                            'description' => $content->description,
                            'terms_and_conditions' => $content->terms_and_conditions,
                            'cancellation_policy' => $content->cancellation_policy,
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
                                'cancellation_policy' => $translation['cancellation_policy'] ?? '',
                            ]
                        );
                    }
                }
            } else {
                $content = Content::create([
                    'request_id' => $hotel->id,
                    'request_type' => 'hotel',
                    'title' => $hotel->hotelName,
                    'description' => $hotel->description,
                    'terms_and_conditions' => $this->termsAndConditions ?: '',
                    'cancellation_policy' => $this->policy ?: '',
                    'language' => 'en',
                ]);

                $languages = Language::where('is_active', 1)
                    ->where('locale', '!=', 'en')
                    ->get();

                foreach ($languages as $lang) {
                    $translation = (new GeminiTranslator)->translateFields([
                        'title' => $content->title, // Use title from content
                        'description' => $content->description,
                        'terms_and_conditions' => $content->terms_and_conditions,
                        'cancellation_policy' => $content->cancellation_policy,
                    ], $lang->name);

                    ContentTranslation::create([
                        'content_id' => $content->id,
                        'language' => $lang->locale,
                        'title' => $translation['title'],
                        'description' => $translation['description'],
                        'terms_and_conditions' => $translation['terms_and_conditions'],
                        'cancellation_policy' => $translation['cancellation_policy'] ?? '',
                    ]);
                }
            }
        });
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

    public function updatedContractExpiration($value)
    {
        $this->contractExpiration = $value;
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

    public function checkAll(array $value, bool $checked)
    {
        if ($checked) {
            foreach ($value as $id) {
                if (!in_array($id, $this->hotelFacility)) {
                    $this->hotelFacility[] = $id;
                }
            }
        } else {
            $this->hotelFacility = array_values(array_diff($this->hotelFacility, $value));
        }
    }

    public function changeAddress($event)
    {
        $this->address = $event;
    }
    public function changeCity($event)
    {
        $this->city = $event;
    }

    public function changeProvice($event)
    {
        $this->province = $event;
    }

    public function changePostal($event)
    {
        $this->postal = $event;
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

    public function updatedSlug($value)
    {
        $this->slug = Str::slug($value);
    }
}
