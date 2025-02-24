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

    public $search;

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
            ->paginate(10);
        return view('coupon::livewire.admin.category.coupon-category-list',['data'=>$data]);
    }


    public function destroy($id)
    {
        CouponCategory::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
