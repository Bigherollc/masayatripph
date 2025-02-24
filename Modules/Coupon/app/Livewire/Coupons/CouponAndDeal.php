<?php

namespace Modules\Coupon\Livewire\Coupons;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Coupon\Models\Coupon;
use Modules\Preference\Models\Currency;

class CouponAndDeal extends Component
{
    use WithPagination;


    public $search;
    public $filter = [
        'products' => [],
        'categories' => []
    ];
    public $product_list;
    public $category_list;

    public function mount()
    {
        $this->product_list = Coupon::$PRODUCTS;
        $this->category_list = Coupon::$CATEGORIES;
    }

    public function render()
    {
        $data = Coupon::query()
            ->paginate(10);
        return view('coupon::livewire.coupon-and-deal', ['data' => $data]);
    }

    public function activate($id)
    {
        Currency::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function destroy($id)
    {
        Currency::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
