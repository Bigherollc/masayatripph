<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaType extends Model
{
    use HasFactory;

    protected $table = 'visaTypes';

    protected $fillable = [
        'visaType',
        'description',
        'imagePath',
    ];

    public function visa()
    {
        return $this->hasMany(Visa::class, 'visaTypeId', 'id');
    }
}
