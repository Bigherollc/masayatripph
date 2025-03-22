<?php

namespace Modules\Dining\Models;

use App\Models\Transaction;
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
        return $this->belongsTo(Transaction::class,'transaction_id','id');
    }
}
