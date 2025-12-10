<?php

namespace Modules\Dining\Models;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserVoucher extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'user_voucher';
    protected $fillable = [
        'voucher_restaurant_id',
        'unique_identifier',
        'user_id',
        'is_redeem',
        'processed_by',
        'transaction_id',
        'usage_limit',
        'usage_count',
        'status',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\UserVoucherFactory::new();
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $appends = [
        'restaurant_name',
        'discount_type',
        'discount_value',
        'voucher_image',
        'discount',
        'remaining_usage',
        'is_fully_used'
    ];

    public function voucherRestaurant()
    {
        return $this->belongsTo(VoucherRestaurant::class, 'voucher_restaurant_id', 'id');
    }

    public function voucherRestaurantDetails()
    {
        $voucherDetails = UserVoucher::with('voucherRestaurant')->where('id', $this->id)->first();

        return $voucherDetails ?? [];
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRestaurantNameAttribute()
    {
        $voucherRestaurant = $this->voucherRestaurant()->first();
        if (!$voucherRestaurant) {
            return null;
        }

        $restaurant = $voucherRestaurant->restaurant()->first();
        return $restaurant ? $restaurant->name : null;
    }

    public function getDiscountTypeAttribute()
    {
        $voucherRestaurant = $this->voucherRestaurant()->first();
        return $voucherRestaurant ? $voucherRestaurant->discount_type : null;
    }

    public function getDiscountValueAttribute()
    {
        $voucherRestaurant = $this->voucherRestaurant()->first();
        return $voucherRestaurant ? $voucherRestaurant->discount_value : null;
    }

    public function getVoucherImageAttribute()
    {
        $voucherRestaurant = $this->voucherRestaurant()->first();

        // Check if voucher restaurant image exists
        if ($voucherRestaurant && $voucherRestaurant->image_path) {
            // return $voucherRestaurant->image_path;
        }

        // Fallback to restaurant image if voucher restaurant image is not available
        $restaurant = $voucherRestaurant ? $voucherRestaurant->restaurant()->first() : null;
        return $restaurant ? $restaurant->restaurant_image : null;
    }

    public function getDiscountAttribute()
    {
        $voucherRestaurant = $this->voucherRestaurant()->first();
        if (!$voucherRestaurant) {
            return null;
        }

        $discountType = $voucherRestaurant->discount_type;
        $discountValue = $voucherRestaurant->discount_value;

        if ($discountType === 'percentage') {
            return $discountValue . '%' . ' OFF';
        } elseif ($discountType === 'fixed') {
            return '₱' . number_format($discountValue, 2) . ' OFF';
        }

        return null;
    }

    public function getRemainingUsageAttribute()
    {
        return max(0, ($this->usage_limit ?? 1) - ($this->usage_count ?? 0));
    }

    public function getIsFullyUsedAttribute()
    {
        return $this->remaining_usage <= 0;
    }

    /**
     * Use the voucher (increment usage count)
     */
    public function useVoucher()
    {
        if ($this->remaining_usage > 0) {
            $this->increment('usage_count');
            return true;
        }
        return false;
    }

    /**
     * Check if voucher can be used
     */
    public function canBeUsed()
    {
        return $this->remaining_usage > 0 && !$this->is_redeem;
    }
}
