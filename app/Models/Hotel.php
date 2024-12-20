<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'propertyTypeId',
        'hotelName',
        'description',
        'map',
        'contactPerson',
        'contactNumber',
        'email',
        'address',
        'city',
        'country',
        'starRating',
        'contractExpiration',
        'contract',
        'minimumRate',
        'status',
        'latitude',
        'longitude',
        'checkIn',
        'checkOut',
        'isFeatured'
    ];

    public function voucher()
    {
        return $this->hasMany(Voucher::class, 'hotelId', 'id');
    }

    public function voucherCategory()
    {
        return $this->hasMany(VoucherCategory::class, 'hotelId', 'id');
    }

    public function userRole()
    {
        return $this->hasMany(UserRole::class, 'hotelId', 'id');
    }

    public function customer()
    {
        return $this->hasMany(Customer::class, 'hotelId', 'id');
    }

    public function settings()
    {
        return $this->hasMany(Settings::class, 'hotelId', 'id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'hotelId', 'id');
    }

    public function favorite()
    {
        return $this->hasMany(Favorite::class, 'hotelId', 'id');
    }

    public function voucherSale()
    {
        return $this->hasMany(VoucherSale::class, 'hotelId', 'id');
    }

    public function room()
    {
        return $this->hasMany(Room::class, 'hotelId', 'id');
    }

    public function roomType()
    {
        return $this->hasMany(RoomType::class, 'hotelId', 'id');
    }

    public function contactPerson()
    {
        return $this->hasMany(HotelContactPerson::class, 'hotelId', 'id');
    }

    public function discountRate()
    {
        return $this->hasMany(RoomDiscountRate::class, 'hotelId', 'id');
    }

    public function roomActionHistory()
    {
        return $this->hasMany(RoomActionHistory::class, 'hotelId', 'id');
    }

    public function hotelImage()
    {
        return $this->hasMany(HotelImage::class, 'hotelId', 'id');
    }

    public function hotelFacility()
    {
        return $this->hasMany(HotelFacility::class, 'hotelId', 'id');
    }

    public function propertyType()
    {
        return $this->belongsTo(HotelPropertyType::class, 'propertyTypeId', 'id');
    }

    public function cancellation()
    {
        return $this->hasMany(CancellationPolicy::class, 'hotelId', 'id');
    }

    public function termsAndConditions()
    {
        return $this->hasMany(TermsAndConditions::class, 'hotelId', 'id');
    }

    public function hotelUserReview()
    {
        return $this->hasMany(HotelUserReviews::class, 'hotelId', 'id');
    }

    public function transactionHotelDetail()
    {
        return $this->hasMany(TransactionHotelDetail::class, 'hotelId', 'id');
    }

    public function ratePlan()
    {
        return $this->hasMany(RatePlan::class, 'hotelId', 'id');
    }
}
