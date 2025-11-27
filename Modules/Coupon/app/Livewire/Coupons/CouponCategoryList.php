<?php

namespace Modules\Coupon\Livewire\Coupons;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\CouponCategory;
use Modules\Preference\Models\Currency;

class CouponCategoryList extends Component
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
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'description', 'title' => 'description'],
    ];
    public function render()
    {
        $data = CouponCategory::orderBy('name')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);
        return view('coupon::livewire.admin.category.coupon-category-list',['data'=>$data]);
    }


    public function destroy($id)
    {
        CouponCategory::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
