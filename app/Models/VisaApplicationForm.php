<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplicationForm extends Model
{
    use HasFactory;

    protected $table = 'visaApplicationForms';

    protected $fillable = [
        'visaId',
        'applicationForm',
    ];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visaId', 'id');
    }
}
