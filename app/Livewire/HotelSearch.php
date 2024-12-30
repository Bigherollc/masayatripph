<?php

namespace App\Livewire;

use App\Models\Amenity;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelPropertyType;
use Livewire\WithPagination;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;

class HotelSearch extends Component
{
    use WithPagination;

    public $search_destination = null;
    public $dateRange = null;
    public $minPrice = 0;
    public $maxPrice = 15000;
    public $rating = [];
    public $search_facility = [];
    public $propertyType = [];

    protected $queryString = ['propertyType', 'minPrice', 'maxPrice','rating'];

    // Reset pagination when a filter is updated
    public function updating($name,$value)
    {
        if (in_array($name, ['minPrice', 'maxPrice']) || (strpos($name, 'propertyType.') === 0) || (strpos($name, 'rating.') === 0)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $startDate = null;
        $endDate = null;

        if ($this->dateRange) {
            $dates = explode('to', $this->dateRange);
            if (count($dates) > 1) {
                $startDate = date('Y-m-d', strtotime($dates[0]));
                $endDate = date('Y-m-d', strtotime($dates[1]));
            }
        }

        $hotels = Hotel::query()
            ->with([
                'room.roomType.roomImage',
                'room.ratePlan',
                'roomType',
            ])
            ->whereHas('room.ratePlan')
            ->when($this->search_destination, function ($query) {
                $query->where(function ($query) {
                    $query->orWhere('hotelName', 'LIKE', '%' . $this->search_destination . '%')
                        ->orWhere('city', 'LIKE', '%' . $this->search_destination . '%')
                        ->orWhere('country', 'LIKE', '%' . $this->search_destination . '%');
                });
            })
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
            ->propertyType($this->propertyType)
            ->rating($this->rating)
            ->roomPrice($this->minPrice, $this->maxPrice)
            ->paginate(12);

        $propertyTypes = HotelPropertyType::withCount('hotel')->get();
        $facilities = FacilityCategory::with(['facility'])->get();
        
        return view('livewire.hotel-search', [
            'hotels' => $hotels,
            'facilities' => $facilities,
            'propertyTypes' => $propertyTypes,
        ]);
    }
    
    public function searchHotel()
    {
        // Handle search logic
    }
}