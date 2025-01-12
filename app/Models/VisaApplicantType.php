<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplicantType extends Model
{
    use HasFactory;

    protected $table = 'visaApplicantTypes';

    protected $fillable = [
        'applicantType',
    ];

    public function visaRequirement()
    {
        return $this->hasOne(VisaRequirement::class, 'applicantTypeId', 'id');
    }
}
