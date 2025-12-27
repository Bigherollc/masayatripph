<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    const IMAGE_COLLECTION = 'voucher_images';

    protected $fillable = [
        'categoryId',
        'voucherName',
        'quantity',
        'city',
        'country',
        'validFrom',
        'validUntil',
        'noOfPax',
        'status',
        'price',
        'description',
        'masayaPoints',
        'custom_inclusions',
        'custom_exclusions'
    ];

    public function voucherCategory()
    {
        return $this->belongsTo(VoucherCategory::class, 'categoryId', 'id');
    }

    public function voucherHighlight()
    {
        return $this->hasMany(VoucherHighlight::class, 'voucherId', 'id');
    }

    public function voucherSale()
    {
        return $this->hasMany(VoucherSale::class, 'voucherId', 'id');
    }

    public function voucherImage()
    {
        return $this->hasMany(VoucherImage::class, 'voucherId', 'id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'voucherId', 'id');
    }

    public function favorite()
    {
        return $this->hasMany(Favorite::class, 'voucherId', 'id');
    }

    public function packageInclusion()
    {
        return $this->hasMany(VoucherPackageInclusion::class, 'voucherId', 'id');
    }

    public function packageExclusion()
    {
        return $this->hasMany(VoucherPackageExclusion::class, 'voucherId', 'id');
    }

    public function countSales()
    {
        return $this->voucherSale->count();
    }

    public function travelPackage()
    {
        return $this->hasOne(TravelPackage::class, 'voucherId', 'id');
    }

    public function featured_image()
    {
        return $this->hasMany(VoucherImage::class, 'voucherId', 'id')
            ->where('isPrimary', 1)
            ->select(['id', 'voucherId', 'imagePath', 'isPrimary']);
    }

    public function additional_images()
    {
        return $this->hasMany(VoucherImage::class, 'voucherId', 'id')
            ->where('isPrimary', 0)
            ->select(['id', 'voucherId', 'imagePath', 'isPrimary']);
    }

    public function reviews()
    {
        return $this->hasMany(VoucherUserReview::class, 'voucherId', 'id');
    }
}
