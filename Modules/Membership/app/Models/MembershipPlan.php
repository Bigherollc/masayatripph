<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'discount_rate',
        'points_multiplier',
        'annual_threshold',
        'is_range',
        'to_annual_threshold'
    ];

    protected $casts = [
        'discount_rate' => 'integer'
    ];

    protected $dates = ['deleted_at'];

    protected $decimalPlaces = 2;

    protected $appends = ['annual_spending_amount_display', 'label_display'];

    public function privileges()
    {
        return $this->belongsToMany(
            MembershipPrivilege::class,
            'membership_plan_privilege',
            'membership_plan_id',
            'membership_privilege_id'
        );
    }

    public static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $model->slug = self::generateUniqueSlug($model->name);
        });

        self::updating(function ($model) {
            $model->slug = self::generateUniqueSlug($model->name, $model->id);
        });
    }
    public static function generateUniqueSlug($name, $ignoreId = null): string
    {
        $slug = Str::slug($name, '-');
        $originalSlug = $slug;
        $count = 1;

        while (self::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        return $slug;
    }

    public function getAnnualSpendingAmountDisplayAttribute()
    {
        if ($this->is_range) {
            return number_format($this->annual_threshold, $this->decimalPlaces) . ' - ' . number_format($this->to_annual_threshold, $this->decimalPlaces);
        }

        return number_format($this->annual_threshold, $this->decimalPlaces);
    }

    public function getLabelDisplayAttribute()
    {
        if ($this->slug === 'member') {
            return $this->name;
        }

        return $this->name . ' Member';
    }
}
