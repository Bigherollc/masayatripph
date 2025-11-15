<?php
namespace Modules\Coupon\Models;

use App\Models\User;
use App\Services\StorageService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// use Modules\Coupon\Database\Factories\CouponFactory;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'expire_at',
        'type',
        'value',
        'min_amount',
        'max_amount',
        'usage_limit',
        'category_id',
        'status',
        'button_label',
        'button_link',
        'description',
        'products',
        'image',
        'image_url',
        'created_by',
        'is_dining',
    ];

    protected $casts = [
        'products' => 'array',
    ];

    public static $PRODUCTS = [
        ['value' => 'hotel', 'title' => 'Hotel'],
        ['value' => 'tour', 'title' => 'Tour'],
        ['value' => 'dining', 'title' => 'Dining'],
    ];

    public static $STATUS = [
        ['value' => 'active', 'title' => 'Active'],
        ['value' => 'inactive', 'title' => 'Inactive'],
    ];
    public static $TYPES = [
        ['value' => 'fixed', 'title' => 'Fixed'],
        ['value' => 'percentage', 'title' => 'Percentage'],
    ];

    public static $CATEGORIES = [
        ['value' => 'coupons', 'title' => 'Coupons'],
        ['value' => 'limited_time_offers', 'title' => 'Limited Time Offers'],
        ['value' => 'special_campaigns', 'title' => 'Special Campaigns'],
        ['value' => 'coupons', 'title' => 'Coupons'],
        ['value' => 'masaya_points', 'title' => 'Masaya Points'],
        ['value' => 'epic_points', 'title' => 'Epic Points'],
    ];

    protected $appends = ['remote_image_url'];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->coupon_code = Str::random(6);
            $model->status      = $model->status ?? 'active';
        });
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function remoteImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => StorageService::getTemporaryUrl($this->image)
        );
    }

    public function category()
    {
        return $this->belongsTo(CouponCategory::class, 'category_id');
    }
}
