<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MembershipPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'discount_rate',
        'points_multiplier',
        'annual_threshold'
    ];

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
}
