<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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
        'isFeatured',
    ];

    protected $appends = [
        'room_price', 'room_point',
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

    public function getRoomPriceAttribute()
    {
        $startDate = request()->get('startDate', now()->format('Y-m-d'));
        $endDate = request()->get('endDate', now()->addDays(1)->format('Y-m-d'));

        $room = $this->room()
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 1)
            ->where('sellingPrice', '>', 0)
            ->orderBy('sellingPrice', 'ASC')
            ->first();

        return $room ? $room->sellingPrice : 0;
    }

    public function getRoomPointAttribute()
    {
        $startDate = request()->get('startDate', now()->format('Y-m-d'));
        $endDate = request()->get('endDate', now()->addDays(1)->format('Y-m-d'));

        $room = $this->room()
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 1)
            ->where('sellingPrice', '>', 0)
            ->orderBy('sellingPrice', 'ASC')
            ->first();

        if (!$room) {
            return 0;
        }

        $contractPrice = $room->contractPrice ?? 0;
        $markupPercentage = $room->markupPercentage ?? 0;
        $markupValue = ($markupPercentage / 100) * $contractPrice;
        $points = ($contractPrice + $markupValue) / 1.2;

        return round($points);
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
        return $this->hasMany(CancellationPolicy::class, 'hotelId', 'id')->orderBy('created_at', 'desc');
    }

    public function termsAndConditions()
    {
        return $this->hasMany(TermsAndConditions::class, 'hotelId', 'id')->orderBy('created_at', 'desc');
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

    public function hotel_images()
    {
        return $this->hasMany(HotelImage::class, 'hotelId', 'id')->select(['hotelId','imagePath','isPrimary']);
    }
    public function featured_image()
    {
        return $this->hasMany(HotelImage::class, 'hotelId', 'id')
            ->where('isPrimary',1)
            ->select(['id','hotelId','imagePath','isPrimary']);
    }

    public function additional_images()
    {
        return $this->hasMany(HotelImage::class, 'hotelId', 'id')
            ->where('isPrimary',0)
            ->select(['id','hotelId','imagePath','isPrimary']);
    }

    public function image_thumbnail()
    {
        $image = $this->hotel_images()->first();

        return $image ? $image->imagePath : null;
    }

    public function getImageAttribute()
    {
        $image = $this->featured_image()->first();
        return $image ? getImageResource($image->imagePath) : null;
    }


    public function scopePropertyType($query, $propertyType)
    {
        return $query->when(count((array) $propertyType) > 0, function ($query) use ($propertyType) {
            $query->whereIn('propertyTypeId', $propertyType);
        });
    }

    public function scopeRating($query, $rating)
    {
        return $query->when(count((array) $rating) > 0, function ($query) use ($rating) {
            $query->whereIn('starRating', $rating);
        });
    }

    public function getFeaturedAttribute()
    {
        return (int)$this->isFeatured ? 'Featured' : null;
    }

    public function scopeRoomPrice($query, $minPrice, $maxPrice)
    {
        return $query->whereHas('room', function ($q) use ($minPrice, $maxPrice) {
            $q->where('status', 1)
              ->where('sellingPrice', '>=', $minPrice)
              ->where('sellingPrice', '<=', $maxPrice);
        });
    }

    public function scopeFacilities($query, $facilities)
    {
        return $query->when(count((array) $facilities) > 0, function ($query) use ($facilities) {
            $query->whereHas('hotelFacility', fn ($q) =>
                $q->whereIn('facilityId', $facilities)
            );
        });
    }
}
