<?php

namespace Modules\Hotels\Livewire;

use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelPropertyType;
use Livewire\WithPagination;
use Livewire\Component;
use Carbon\Carbon;

class HotelSearch extends Component
{
    use WithPagination;

    public $destination = '';
    public $dates = null;
    public $minPrice = 0;
    public $maxPrice = 15000;
    public $rating = [];
    public $search_facility = [];
    public $propertyType = [];
    public $adults = 2;
    public $childrens = 0;
    public $rooms = 1;

    protected $queryString = ['propertyType', 'minPrice', 'maxPrice', 'rating', 'adults', 'childrens', 'rooms'];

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
        
        session()->forget('startDate');
        session()->forget('endDate');

        if ($this->dates) {
            $dates = explode('to', $this->dates);
            if (count($dates) > 1) {
                $startDate = Carbon::parse($dates[0]);
                $endDate = Carbon::parse($dates[1]);
            }
        } else {
            $startDate = Carbon::now();
            $endDate =Carbon::now()->addDay();
            
        }

        session(['startDate' => $startDate->format('Y-m-d'), 'endDate' => $endDate->format('Y-m-d')]);

        $hotels = Hotel::query()
            ->with([
                'room.roomType.roomImage',
                'room.ratePlan',
                'roomType',
            ])
            
            ->when($this->destination, function ($query) {
                $query->where(function ($query) {
                    $query->orWhere('hotelName', 'LIKE', '%' . $this->destination . '%')
                        ->orWhere('city', 'LIKE', '%' . $this->destination . '%')
                        ->orWhere('country', 'LIKE', '%' . $this->destination . '%');
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereHas('room', function ($q) use ($startDate, $endDate) {
                    $q->where('status', 1)
                        ->where('date', '>=', $startDate)
                        ->where('date', '<=', $endDate)
                        ->where('availability', '>=', $this->rooms)
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($subQuery) {
                            $subQuery->where('status', 1);
                        });
                });
            })
            ->whereHas('roomType', function ($q) {
                $q->where('adultMax','>=', $this->adults)
                    ->where('childMax', '>=', $this->childrens);
            })
            ->whereHas('room.ratePlan')
            ->propertyType($this->propertyType)
            ->rating($this->rating)
            ->roomPrice($this->minPrice, $this->maxPrice)
            ->paginate(12);


        $propertyTypes = HotelPropertyType::withCount('hotel')->get();
        $facilities = FacilityCategory::with(['facility'])->get();
            
        return view('hotels::livewire.hotels.search', [
            'hotels' => $hotels,
            'facilities' => $facilities,
            'propertyTypes' => $propertyTypes
        ]);
    }
}