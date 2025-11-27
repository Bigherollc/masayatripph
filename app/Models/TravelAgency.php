<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelAgency extends Model
{
    use HasFactory;

    protected $table = 'travelAgencies';

    protected $fillable = [
        'travelAgency',
        'contactPerson',
        'contactNumber',
        'email',
        'address',
        'city',
        'country',
        'status',
    ];

    public function travelPackage()
    {
        return $this->hasMany(TravelPackage::class, 'travelAgencyId', 'id');
    }
}
