<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaStep extends Model
{
    use HasFactory;

    protected $table = 'visaSteps';

    protected $fillable = [
        'visaId',
        'step',
    ];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visaId', 'id');
    }
}
