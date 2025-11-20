<?php

namespace Modules\Coupon\Livewire\Coupons;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Coupon\Models\Coupon;
use Modules\Preference\Models\Currency;

class CouponList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $columns = [
        ['field' => 'image', 'title' => 'Image', 'type' => 'imageResource'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'coupon_code', 'title' => 'Code'],
        ['field' => 'type', 'title' => 'Type'],
        ['field' => 'value', 'title' => 'Value'],
        ['field' => 'status', 'title' => 'Status','type' => 'chips'],
        ['field' => 'description', 'title' => 'description'],
    ];
    public function render()
    {
        $data = Coupon::orderBy('created_at', 'desc')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('type', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('status', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);
        return view('coupon::livewire.admin.coupon.coupon-list',['data'=>$data]);
    }

    public function activate($id){
        Currency::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function destroy($id)
    {
        Coupon::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
