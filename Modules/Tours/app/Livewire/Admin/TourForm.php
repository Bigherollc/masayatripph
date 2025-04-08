<?php

namespace Modules\Tours\Livewire\Admin;

use App\Models\HotelImage;
use App\Models\Merchant;
use App\Models\TravelPackage;
use App\Models\Voucher;
use App\Models\VoucherExclusion;
use App\Models\VoucherImage;
use App\Models\VoucherInclusion;
use App\Services\StorageService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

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

    public $removed_images = [];

    public $featured_image_url = [];

    public $additional_images = [];

    public $additional_images_url = [];

    public $voucherInclusions = [];

    public $voucherExclusions = [];

    public array $inclusions = [];

    public array $exclusions = [];

    public $tabs = [
        ['index' => 0, 'value' => 'general', 'title' => 'General Information'],
        ['index' => 1, 'value' => 'demographic', 'title' => 'Demographic Information'],
        ['index' => 2, 'value' => 'accommodation_transportation', 'title' => 'Accommodation and Transportation'],
        ['index' => 3, 'value' => 'inclusion_exclusion', 'title' => 'Inclusion and Exclusion'],
    ];

    public $activeTab = 'general';

    public $higherActiveTab = 0;

    public $additional_images_temp;

    public function mount($category = null, $subCategory = null, $touristType = null)
    {
        $this->category = $category;
        $this->subCategory = $subCategory;
        $this->touristType = $touristType;

        $this->loadInclusions();
        $this->loadExclusions();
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
        $this->featured_image_url = $this->featured_image_url->reject(fn ($item) => $item->id == $id)->values();

    }

    public function removeExistingAdditionalImages($id)
    {

        $this->additional_images_url = $this->additional_images_url->reject(fn ($item) => $item->id == $id)->values();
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
                    'merchant' => 'required|string|max:255',
                    'package_name' => 'required|string|max:255',
                    'pax' => 'required|integer|min:1',
                    'validFrom' => 'required',
                    'validTo' => 'required',
                    'price' => 'required|numeric|min:0',
                    'masaya_points' => 'required|integer|min:0',
                    'quantity' => 'required|integer|min:0',
                    'description' => 'required|string|max:1000',
                    'itinerary' => 'required|string|max:1000',
                    'featured_image' => ['array', 'max:1', 'required_if:id,null', 'required'],
                    'featured_image.*' => ['image', 'max:2048'],
                    'additional_images.*' => ['image', 'max:2048'],
                    'additional_images' => ['array', 'required_if:id,null', 'required'],
                ];

                $this->validate($rules);

                break;

            case 'demographic':
                $rules = [
                    'address' => 'required|string|max:255',
                ];

                $this->validate($rules);
                break;

            case 'accommodation_transportation':
                $rules = [
                    'transportation' => 'required|string|max:255',
                    'accommodation' => 'required|string|max:1000',
                ];

                $this->validate($rules);
                break;

            case 'inclusion_exclusion':
                $rules = [
                    'inclusions' => 'required|array|min:1',
                    'exclusions' => 'required|array|min:1',
                ];
                $this->validate($rules);

                $this->submit();
                break;

        }
    }

    public function submit()
    {
        DB::transaction(function () {



            $voucherData = [
                'categoryId' => 2,
                'quantity' => $this->quantity,
                'city' => $this->city,
                'country' => $this->country,
                'validFrom' => $this->validFrom,
                'validUntil' => $this->validTo,
                'noOfPax' => $this->pax,
                'price' => $this->price,
                'masayaPoints' => $this->masaya_points,
                'voucherName' => $this->package_name,
                'description' => $this->description,
                'status' => 1,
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
                    'voucherExclusionId' => $exclusionId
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
            ];

            $package = TravelPackage::create($packageData);

            if(count($this->featured_image) > 0) {
                VoucherImage::where(  'voucherId', $voucher->id)->delete();
            }
            if(count($this->additional_images) > 0) {
                VoucherImage::where(  'voucherId', $voucher->id)->delete();
            }

            foreach ($this->featured_image as $image) {
                $fileName = $image->getClientOriginalName();
                $filePath = Voucher::IMAGE_COLLECTION.'/' . $fileName;

                $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                VoucherImage::create([
                    'voucherId' => $voucher->id,
                    'imagePath' => $savedPath,
                    'isPrimary' => 1,
                ]);
            }

            foreach ($this->additional_images as $image) {
                $fileName = $image->getClientOriginalName();
                $filePath = Voucher::IMAGE_COLLECTION.'/' . $fileName;

                $savedPath = StorageService::storeToMultipleDisk($filePath, $image->get());

                VoucherImage::create([
                    'voucherId' => $voucher->id,
                    'imagePath' => $savedPath,
                    'isPrimary' => 0,
                ]);
            }

            session()->flash('success', 'Tour Package successfully created.!');
        });


    }

    public function render()
    {
        $this->merchants = Merchant::options();

        return view('tours::livewire.admin.tour-form');
    }
}
