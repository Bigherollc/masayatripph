<?php

namespace App\Http\Livewire;

use App\Models\Amenity;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelPropertyType;
use Livewire\Component;
use Livewire\WithPagination;

class HotelSearch extends Component
{
    use WithPagination;

    public $destination = '';
    public $minPrice = 0;
    public $maxPrice = 15000;
    public $rating = [];
    public $search_facility = [];
    public $propertyType = [];

    public function render()
    {
        $hotels = Hotel::query()
            ->select('id', 'city', 'country', 'starRating', 'hotelName')
            ->propertyType($this->propertyType)
            ->rating($this->rating)
            ->roomPrice($this->minPrice, $this->maxPrice)
            ->paginate(12);

        $propertyTypes = HotelPropertyType::query()
            ->withCount('hotel')
            ->get();

//        $amenities = Amenity::query()
//            ->orderBy('amenity')
//            ->select(['id','amenity'])->get();

        $facilities = FacilityCategory::query()
            ->with(['facility'])
            ->get();

        return view('livewire.hotel-search', [
            'hotels' => $hotels,
            'facilities' => $facilities,
            'propertyTypes' => $propertyTypes
        ]);
    }
}
