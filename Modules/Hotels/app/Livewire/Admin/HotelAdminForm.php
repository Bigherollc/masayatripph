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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use function Laravel\Prompts\select;

class HotelAdminForm extends Component
{
    use WithFileUploads;

    public $id = '';
    public $propertyTypeId = '';
    public $hotelName;
    public $contactNumber;
    public $email;
    public $address;
    public $city;
    public $country;
    public $starRating;
    public $contractExpiration;
    public $minimumRate;
    public $description;
    public $primaryImageIndex;
    public $hotelFacility = [];
    public $isHighlight;
    public $latitude = '14.5995';
    public $longitude = '120.9842';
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


// Contact People Fields
    public $contactPeople_firstName;
    public $contactPeople_lastName;
    public $contactPeople_contactNumber;
    public $contactPeople_designation;
    public $contactPeople_email;
    public $contactPeople_userType;

// Image Fields
    public $featured_image = [];
    public $additional_images = [];
    public $contract = [];


    public $tabs = [
        ['index' => 0, 'value' => 'general', 'title' => 'General Information'],
        ['index' => 1, 'value' => 'demographic', 'title' => 'Demographic Information'],
        ['index' => 2, 'value' => 'affiliation', 'title' => 'Affiliation'],
        ['index' => 3, 'value' => 'contact', 'title' => 'Property Contact'],
        ['index' => 4, 'value' => 'policies', 'title' => 'Policies'],
        ['index' => 5, 'value' => 'facilities', 'title' => 'Facilities'],
    ];

    public $propertyTypes = [];
    public $countries = [];
    public $userTypes = [];
    public $categories = [];
    public $facilities = [];

    public $activeTab = 'general';
    public $higherActiveTab = 0;

    public function mount($hotel = null)
    {
        $this->propertyTypes = HotelPropertyType::all();
        $this->countries = Country::orderBy('name')->get();
        $this->userTypes = UserType::all();
        $this->categories = FacilityCategory::all();
        $this->facilities = Facility::with('category')->get();

        if ($hotel) {
            $this->id = $hotel->id;
            $this->hotelName = $hotel->hotelName;
            $this->propertyTypeId = $hotel->propertyTypeId ?? '';
            $this->contactNumber = $hotel->contactNumber ?? '';
            $this->email = $hotel->email ?? '';
            $this->address = $hotel->address ?? '';
            $this->city = $hotel->city ?? '';
            $this->country = $hotel->country ?? '';
            $this->starRating = $hotel->starRating ?? '';
            $this->contractExpiration = $hotel->contractExpiration ?? '';
            $this->minimumRate = $hotel->minimumRate ?? '';
            $this->description = $hotel->description ?? '';
            $this->primaryImageIndex = $hotel->primaryImageIndex ?? '';
            $this->hotelFacility = [];
            $this->isHighlight = $hotel->isHighlight ?? '';
            $this->latitude = $hotel->latitude ?? '14.5995';
            $this->longitude = $hotel->longitude ?? '120.9842';
            $this->checkIn = $hotel->checkIn ?? '';
            $this->checkOut = $hotel->checkOut ?? '';
            $this->termsAndConditions = $hotel->termsAndConditions ?? '';
            $this->daysToCancel = $hotel->daysToCancel ?? '';
            $this->isWithCancellationFee = $hotel->isWithCancellationFee ?? '';
            $this->cancellationFee = $hotel->cancellationFee ?? '';
            $this->isRefundable = $hotel->isRefundable ?? '';
            $this->refund = $hotel->refund ?? '';
            $this->policy = $hotel->policy ?? '';

            // Contact People Fields
            $this->contactPeople = $hotel->contactPeople ?? [];
            $this->contactPeople_firstName = $hotel->contactPeople_firstName ?? '';
            $this->contactPeople_lastName = $hotel->contactPeople_lastName ?? '';
            $this->contactPeople_contactNumber = $hotel->contactPeople_contactNumber ?? '';
            $this->contactPeople_designation = $hotel->contactPeople_designation ?? '';
            $this->contactPeople_email = $hotel->contactPeople_email ?? '';
            $this->contactPeople_userType = $hotel->contactPeople_userType ?? '';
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

        if ($currentPos !== false && isset($tabs[$currentPos + 1])) {
            $this->activeTab = $tabs[$currentPos + 1];
            $this->higherActiveTab = $currentPos + 1;
        }
    }

    public function validateStep($tab)
    {

        switch ($tab) {
            case 'general':
            {
                $this->validate([
                    'propertyTypeId' => ['required', 'integer', 'exists:hotelPropertyTypes,id'],
                    'hotelName' => ['required', 'string', 'max:255'],
                    'contactNumber' => ['required', 'string', 'max:20'],
                    'email' => ['required', 'email', 'max:255'],
                    'minimumRate' => ['required', 'numeric', 'min:0'],
                    'description' => ['required', 'string'],
                    'featured_image' => ['required', 'array', 'min:1', 'max:1'],
                    'featured_image.*' => ['image', 'max:2048'],
                    'additional_images.*' => ['image', 'max:2048'],
                    'additional_images' => ['required', 'array', 'min:1'],
                ]);
                break;
            }
            case 'demographic':
            {
                $this->validate([
                    'address' => ['required', 'string', 'max:255'],
                    'city' => ['required', 'string', 'max:255'],
                    'country' => ['required'],
                ]);
                break;
            }
            case 'affiliation':
            {
                $this->validate([
                    'starRating' => ['required'],
                    'contractExpiration' => ['required'],
                    'contract' => ['required'],
                    'contract.*' => ['required', 'file', 'max:2048'],
                ]);
                break;
            }
            case 'contact':
            {
                $this->validate([
                    'contactPeople_firstName' => ['required'],
                    'contactPeople_lastName' => ['required'],
                    'contactPeople_contactNumber' => ['required'],
                    'contactPeople_email' => ['required'],
                    'contactPeople_userType' => ['nullable'],
                ]);
                break;
            }
            case 'policies':
            {
                $this->validate([
                    'daysToCancel' => ['required', 'min:0'],
                    'isWithCancellationFee' => ['required'],
                    'cancellationFee' => ['required_if:isWithCancellationFee,true', 'min:0'],
                    'isRefundable' => ['required', 'boolean'],
                    'refund' => ['required_if:isRefundable,true', 'min:0',],
                ]);
                break;
            }
            case 'facilities':
            {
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
        $contract = count($this->contract) > 0 ? $this->contract[0]->store('hotel_contracts') : '';
        $data = [
            'propertyTypeId' => $this->propertyTypeId,
            'hotelName' => $this->hotelName,
            'contactNumber' => $this->contactNumber,
            'email' => $this->email,
            'minimumRate' => $this->minimumRate,
            'description' => $this->description,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'starRating' => $this->starRating,
            'contractExpiration' => $this->contractExpiration,
            'daysToCancel' => $this->daysToCancel,
            'isWithCancellationFee' => $this->isWithCancellationFee,
            'cancellationFee' => $this->cancellationFee,
            'isRefundable' => $this->isRefundable,
            'contract' => $contract,
            'refund' => $this->refund,
            'checkIn' => $this->checkIn,
            'checkOut' => $this->checkOut,
            'hotelFacility' => $this->hotelFacility,
        ];
//        dd($data);
        DB::transaction(function () use ($data) {
            $hotel = Hotel::create($data);

            foreach ($this->featured_image as $image) {
                HotelImage::create([
                    'hotelId' => $hotel->id,
                    'imagePath' => $image->store('hotel_images', 'public'),
                    'isPrimary' => 1,
                ]);
            }

            foreach ($this->additional_images as $image) {
                HotelImage::create([
                    'hotelId' => $hotel->id,
                    'imagePath' => $image->store('hotel_images', 'public'),
                    'isPrimary' => 0,
                ]);
            }

            HotelFacility::where('id', $hotel->id)->delete();
            foreach ($this->hotelFacility as $facility_id) {

               HotelFacility::create([
                   'hotelId' => $hotel->id,
                   'facilityId' => (int)$facility_id,
               ]);
            }

            HotelContactPerson::updateOrCreate(['hotelId' => $hotel->id],[
                'hotelId' => $hotel->id,
                'firstName' => $this->contactPeople_firstName,
                'lastName' => $this->contactPeople_lastName,
                'email' => $this->contactPeople_email,
                'contactNumber' =>$this->contactPeople_contactNumber,
                'designation' => $this->contactPeople_designation,
            ]);

            CancellationPolicy::create([
                'hotelId' => $hotel->id,
                'daysToCancel' => $this->daysToCancel,
                'isWithCancellationFee' => $this->isWithCancellationFee,
                'cancellationFee' => $this->cancellationFee ?? 0,
                'isRefundable' => $this->isRefundable,
                'refund' => $this->refund ?? 0,
                'policy' => $this->policy,
            ]);

            TermsAndConditions::create([
                'hotelId' => $hotel->id,
                'title' => $hotel->hotelName,
                'termsAndConditions' => $this->termsAndConditions,
                'status' => 1,
            ]);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Hotel',
                'description' => 'Added '.$hotel->hotelName.' in Hotels',
            ]);

        });
        session()->flash('success', 'Hotel successfully created!');
        return redirect()->to('/hotel');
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

    public function updatedAdditionalImages($value)
    {

        $this->additional_images = $value;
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

    public function removeAdditionalImages($index)
    {
        unset($this->additional_images[$index]);
        $this->additional_images = array_values($this->images);
    }

}
