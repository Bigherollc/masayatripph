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

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\FranchiseFactory::new();
    }

    /**
     *  Custom Methods
     */

    public function activate()
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate()
    {
        $this->is_active = false;
        $this->save();
    }

    /**
     * Relationships
     */
    
    public function restaurants()
    {
        return $this->hasMany(Restaurant::class, 'franchise_id', 'id');
    }
}
