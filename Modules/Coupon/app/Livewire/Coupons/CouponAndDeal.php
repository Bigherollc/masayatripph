<?php

namespace Modules\Coupon\Livewire\Coupons;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\CouponCategory;
use Modules\Coupon\Models\UserCoupon;
use Modules\Preference\Models\Currency;

class CouponAndDeal extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search;
    public $filter_products = [];
    public $filter_categories = [];

    public $product_list;
    public $category_list;

    public function mount()
    {
        $this->product_list = Coupon::$PRODUCTS;
        $this->category_list = CouponCategory::orderBy('name')->get()->map(function ($category) {
            return [
                'value' => $category->id,
                'title' => $category->name,
            ];
        })->toArray();
    }

    public function updatedFilterProducts()
    {
        $this->resetPage();
    }

    public function updatedFilterCategories()
    {
        $this->resetPage();
    }
    public function render()
    {



        $query = Coupon::query()->where('status', 'active');

        if (!empty($this->filter_products)) {
            $query->whereJsonContains('products', $this->filter_products);
        }

        if (!empty($this->filter_categories)) {
            $query->whereIn('category_id', $this->filter_categories);
        }
        if(Auth::check()){
            $user_coupons = UserCoupon::where('user_id', Auth::id())->pluck('coupon_id')->toArray();
            $query->whereNotIn('id', $user_coupons);
        }

        $data = $query->paginate(10);

        return view('coupon::livewire.coupon-and-deal', ['data' => $data]);
    }

    public function claim($id)
    {
       if( Auth::check()){
           auth()->user()->coupons()->attach($id);
           session()->flash('success', 'Coupon successfully claimed.');
       }else{

       }

    }
}
