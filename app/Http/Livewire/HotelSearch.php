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

    public $search_destination = '';
    public $dateRange = '';
    public $minPrice = 0;
    public $maxPrice = 15000;
    public $rating = [];
    public $search_facility = [];
    public $propertyType = [];

    public function render()
    {
        $startDate = null;
        $endDate = null;
        $dates = explode('to', $this->dateRange);
        if ($this->dateRange && count($dates) > 1) {

            $startDate = date('Y-m-d', strtotime($dates[0]));
            $endDate = date('Y-m-d', strtotime($dates[1]));
        }

        $hotels = Hotel::query()
            ->whereHas('room.ratePlan')
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereHas('room', function ($q) use ($startDate, $endDate) {
                    $q->where('status', 1)
                        ->where('date', '>=', $startDate)
                        ->where('date', '<=', $endDate)
                        ->where('availability', '>', 0)
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($subQuery) {
                            $subQuery->where('status', 1);
                        });
                });
            })
            ->when($this->search_destination,function ($query) {
                $query->where(function ($query) {
                    $query->orWhere('hotelName', 'LIKE', '%' . $this->search_destination . '%')
                        ->orWhere('city', 'LIKE', '%' . $this->search_destination . '%')
                        ->orWhere('country', 'LIKE', '%' . $this->search_destination . '%');
                });
            })
            ->whereHas('roomType')
            ->select('id', 'city', 'country', 'starRating', 'hotelName')
            ->propertyType($this->propertyType)
            ->rating($this->rating)
            ->roomPrice($this->minPrice, $this->maxPrice)
            ->paginate(12);

        $propertyTypes = HotelPropertyType::query()
            ->withCount('hotel')
            ->get();


        $facilities = FacilityCategory::query()
            ->with(['facility'])
            ->get();

        return view('livewire.hotel-search', [
            'hotels' => $hotels,
            'facilities' => $facilities,
            'propertyTypes' => $propertyTypes
        ]);
    }
    public function searchHotel(){

    }
}
