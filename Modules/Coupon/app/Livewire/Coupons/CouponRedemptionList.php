<?php

namespace Modules\Coupon\Livewire\Coupons;

use App\Models\CouponTransaction;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Coupon\Models\UserCoupon;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\CouponCategory;
use App\Models\User;

class CouponRedemptionList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $perPage = 10;

    public $columns = [
        ['field' => 'user_id', 'title' => 'MEMBER ID'],
        ['field' => 'user_name', 'title' => 'MEMBER NAME'],
        ['field' => 'coupon_name', 'title' => 'COUPON NAME'],
        ['field' => 'category_name', 'title' => 'VOUCHER CATEGORY'],
        ['field' => 'redeemed_at', 'title' => 'REDEMPTION DATE'],
        ['field' => 'redemption_status', 'title' => 'REDEMPTION STATUS'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $data = CouponTransaction::query()
            ->select(
                'coupon_transactions.id',
                'users.id as user_id',
                \DB::raw("CONCAT(users.firstName, ' ', users.lastName) as user_name"),
                'coupons.name as coupon_name',
                'coupon_categories.name as category_name',
                \DB::raw('DATE(coupon_transactions.updated_at) as redeemed_at'),
                'coupon_transactions.status as redemption_status'
            )
            ->leftJoin('users', 'users.id', '=', 'coupon_transactions.user_id')
            ->leftJoin('coupons', 'coupons.id', '=', 'coupon_transactions.coupon_id')
            ->leftJoin('coupon_categories', 'coupon_categories.id', '=', 'coupons.category_id')
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('users.firstName', 'like', '%' . $this->search . '%')
                        ->orWhere('users.lastName', 'like', '%' . $this->search . '%')
                        ->orWhere('coupons.name', 'like', '%' . $this->search . '%')
                        ->orWhere('coupon_categories.name', 'like', '%' . $this->search . '%')
                        ->orWhere('coupon_categories.description', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('id')
        ->paginate($this->perPage);



        return view('coupon::livewire.admin.redemption.redemption_list', [
            'data' => $data,
            'columns' => $this->columns,
        ]);
    }
}
