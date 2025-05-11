<?php

namespace Modules\Hotels\Livewire\Admin;

use App\Models\Hotel;
use App\Models\HotelPropertyType;
use Livewire\Component;
use Livewire\WithPagination;
use function Laravel\Prompts\select;

class HotelAdminList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $propertyType = 'all';

    public $status = 'all';

    public $featured = 'all';

    public $perPage = 10;


    public $statuses = [
        ['value' => 'all', 'title' => 'All'],
        ['value' => '1', 'title' => 'Active Hotel'],
        ['value' => '0', 'title' => 'Inactive Hotel'],
    ];

    public $perPages = [
        ['value' => 5, 'title' => '5'],
        ['value' => 10, 'title' => '10'],
        ['value' => 25, 'title' => '25'],
        ['value' => 50, 'title' => '50'],
        ['value' => 100, 'title' => '100'],
    ];

    public $featured_statuses = [
        ['value' => 'all', 'title' => 'All'],
        ['value' => '1', 'title' => 'Only Featured'],
        ['value' => '0', 'title' => 'Not Featured'],
    ];

    public $propertyTypes = [];

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'propertyType', 'title' => 'Property'],
        ['field' => 'hotelName', 'title' => 'Name', 'width' => '30%'],
        ['field' => 'contactNumber', 'title' => 'Contact Number'],
        ['field' => 'city', 'title' => 'City'],
        ['field' => 'featured', 'title' => 'Status', 'type' => 'chips', 'color' => [
            'success' => 'Featured',
        ]],
    ];

    public function updated($property)
    {
        if (in_array($property, ['search', 'propertyType', 'status', 'featured','perPage'])) {
            $this->resetPage();
        }
    }

    public function mount()
    {
        $hotel = HotelPropertyType::get()->map(function ($item) {
            return [
                'value' => $item->id,
                'title' => $item->propertyType
            ];
        })->toArray();

        $this->propertyTypes = [['value' => 'all', 'title' => 'All Property Types'],...$hotel];
    }

    public function render()
    {

        $data = Hotel::query()
            ->leftJoin('hotelPropertyTypes as hpt', 'hpt.id', '=', 'hotels.propertyTypeId')
            ->select([
                'hotels.id',
                'hotels.hotelName',
                'hotels.contactNumber',
                'hotels.city',
                'hotels.status',
                'hotels.isFeatured',
                'hpt.propertyType as propertyType',
            ])
            ->when($this->propertyType && $this->propertyType !== 'all', function ($query) {
                $query->where('hotels.propertyTypeId', $this->propertyType);
            })
            ->when($this->status !== null && $this->status !== 'all', function ($query) {
                $query->where('hotels.status', (int) $this->status);
            })
            ->when($this->featured !== null && $this->featured !== 'all', function ($query) {
                $query->where('hotels.isFeatured', (int) $this->featured);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('hotels.hotelName', 'like', "%{$this->search}%")
                        ->orWhere('hotels.contactNumber', 'like', "%{$this->search}%")
                        ->orWhere('hotels.city', 'like', "%{$this->search}%")
                        ->orWhere('hpt.propertyType', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('hotels.created_at', 'desc')
            ->paginate($this->perPage);

        return view('hotels::livewire.admin.hotel-admin-list', ['data' => $data]);
    }

    public function resetFilter(){
        $this->reset(['search', 'perPage']);
        $this->propertyType = 'all';
        $this->status = '1';
        $this->featured = 'all';
        $this->perPage = 10;

        $this->resetPage();
    }
}
