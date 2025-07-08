<?php

namespace Modules\RestaurantManagers\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantManager extends Model
{
    use HasFactory;

    protected $table = 'restaurant_managers';

    protected $fillable = [
        'user_id',
        'restaurant_id',
        'role',
        'permissions',
        'joined_date',
        'is_primary',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'joined_date' => 'datetime',
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user that owns the restaurant manager.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the restaurant that this manager manages.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\Modules\Dining\Models\Restaurant::class);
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
}
