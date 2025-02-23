<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Dining\Database\Factories\FranchiseFactory;

class Franchise extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'franchise';
    protected $fillable = [
        'name',
        'alias',
        'is_active',
        'validity_from',
        'validity_to'
    ];

    protected static function newFactory(): FranchiseFactory
    {
        return FranchiseFactory::new();
    }

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class, 'franchise_id', 'id');
    }
}
