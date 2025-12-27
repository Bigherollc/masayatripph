<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TravelPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'travelPackages';

    protected $fillable = [
        'voucherId',
        'merchantId',
        'type',
        'touristCategory',
        'tourCategory',
        'tourSubCategory',
        'accommodation',
        'transportation',
        'itinerary',
        'latitude',
        'longitude',
        'isFeatured',
        'tour_type',
        'tour_category',
        'slug',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }

    public function image()
    {
        return $this->hasMany(TravelPackageImage::class, 'travelPackageId', 'id');
    }

    public function transactionTravelPackageDetail()
    {
        return $this->hasMany(TransactionTravelPackageDetail::class, 'travelPackageId', 'id');
    }

    public function image_thumbnail()
    {
        $image = $this->image()->first();

        return $image ? $image->imagePath : null;
    }

    public function rates()
    {
        return $this->hasMany(TravelRate::class, 'travel_package_id', 'id');
    }
}
