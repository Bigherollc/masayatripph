<?php

namespace Modules\Coupon\Livewire\Coupons;

use App\Models\CouponTransaction;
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

    public $filter_products = [];
    public $filter_categories = [];

    public $product_list;
    public $category_list;

    public function mount()
    {
        // Translate product titles
        $this->product_list = array_map(function ($product) {
            return [
                'value' => $product['value'],
                'title' => __('messages.product_' . $product['value']),
            ];
        }, Coupon::$PRODUCTS);

        // Translate category names using translation keys
        $this->category_list = CouponCategory::orderBy('name')->get()->map(function ($category) {
            // Map category names to translation keys
            $translationKey = $this->getCategoryTranslationKey($category->name);
            return [
                'value' => $category->id,
                'title' => __($translationKey),
            ];
        })->toArray();
    }

    /**
     * Map category names to translation keys
     */
    private function getCategoryTranslationKey($categoryName)
    {
        $categoryMappings = [
            'Hotel' => 'messages.category_hotel',
            'Last Minute Sale' => 'messages.category_last_minute_sale',
            'Membership' => 'messages.category_membership',
            'Coupons' => 'messages.category_coupons',
            'Limited Time Offers' => 'messages.category_limited_time_offers',
            'Special Campaigns' => 'messages.category_special_campaigns',
            'Flash Sales' => 'messages.category_flash_sales',
            'Seasonal Deals' => 'messages.category_seasonal_deals',
            'Holiday Specials' => 'messages.category_holiday_specials',
            'VIP Offers' => 'messages.category_vip_offers',
            'Early Bird' => 'messages.category_early_bird',
        ];

        return $categoryMappings[$categoryName] ?? 'messages.category_' . strtolower(str_replace(' ', '_', $categoryName));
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

        $data = $query->paginate($this->perPage);

        return view('coupon::livewire.coupon-and-deal', ['data' => $data]);
    }

    public function claim($id)
    {
       if( Auth::check()){
           auth()->user()->coupons()->attach($id);
           $user = auth()->user();
           $user_coupons = UserCoupon::where('user_id',$user->id)->where('coupon_id', $id)->first();

           CouponTransaction::create([
                'user_id' => $user->id,
                'coupon_id' => $id,
                'user_coupon_id' => $user_coupons->id,
                'status' => 'pending',
            ]);
           session()->flash('success', __('messages.coupon_successfully_claimed'));
       }else{

       }

    }
}
