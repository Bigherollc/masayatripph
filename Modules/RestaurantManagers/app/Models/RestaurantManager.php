<?php

namespace Modules\RestaurantManagers\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class RestaurantManager extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'restaurant_managers';
    protected $guard_name = 'partner';

    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'password',
        'role',
        'permissions',
        'joined_date',
        'is_primary',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'permissions' => 'array',
        'joined_date' => 'datetime',
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
        'status' => 'boolean',
        'password' => 'hashed',
    ];

    /**
     * Get the restaurant that this manager manages.
     */
    // public function restaurant(): BelongsTo
    // {
    //     return $this->belongsTo(\Modules\Dining\Models\Restaurant::class);
    // }

    /**
     * Get the restaurants that this manager is associated with.
     * This is a many-to-many relationship.
     */
    public function restaurants()
    {
        return $this->belongsToMany(
            \Modules\Dining\Models\Restaurant::class,
            'restaurant_manager_restaurant',
            'restaurant_manager_id',
            'restaurant_id'
        );
    }

    /**
     * Get the full name attribute.
     */
    public function getFullNameAttribute(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    /**
     * Scope to get only active managers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only primary managers.
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope to filter by restaurant.
     */
    public function scopeByRestaurant($query, $restaurantId)
    {
        return $query->where('restaurant_id', $restaurantId);
    }

    /**
     * Check if the manager has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Check if the manager is an owner.
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Check if the manager is a manager.
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if the manager is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Check if the manager has a valid role.
     */
    public function hasValidRole(): bool
    {
        return in_array($this->role, ['owner', 'manager', 'staff']);
    }

    /**
     * Get all valid roles.
     */
    public static function getValidRoles(): array
    {
        return ['owner', 'manager', 'staff'];
    }

    /**
     * Check if the manager can manage other managers.
     */
    public function canManageOthers(): bool
    {
        return in_array($this->role, ['owner', 'manager']);
    }

    /**
     * Get the display name for the role.
     */
    public function getRoleDisplayNameAttribute(): string
    {
        return match($this->role) {
            'owner' => 'Owner',
            'manager' => 'Manager', 
            'staff' => 'Staff',
            default => ucfirst($this->role)
        };
    }

    /**
     * Check if the manager is verified.
     */
    public function isVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Find manager by email for authentication.
     */
    public static function findByEmail(string $email): ?self
    {
        return static::where('email', $email)->first();
    }
}
