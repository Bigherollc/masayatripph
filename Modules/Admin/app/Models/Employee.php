<?php

namespace Modules\Admin\Models;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employee extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'mobile_number',
        'email',
        'employee_id',
        'password',
        'country_id',
        'status',
        'is_default'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // protected static function newFactory(): EmployeeFactory
    // {
    //     // return EmployeeFactory::new();
    // }

    protected $appends = ['name', 'role_name', 'country_name'];

    /**
     * employee belongs to country
     */
    public function country() : BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function getRoleNameAttribute()
    {
        return $this->getRoleNames()->first();
    }

    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getCountryNameAttribute()
    {
        return $this->country->name;
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeNotDefault($query)
    {
        return $query->where('is_default', 0);
    }

    public function restaurant()
    {
        return $this->belongsTo(\Modules\Dining\Models\Restaurant::class, 'restaurant_id');
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'employee_hotel', 'employee_id', 'hotel_id');
    }
}
