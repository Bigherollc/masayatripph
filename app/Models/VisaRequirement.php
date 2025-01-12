<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaRequirement extends Model
{
    use HasFactory;

    protected $table = 'visaRequirements';

    protected $fillable = [
        'visaId',
        'applicantTypeId',
        'requirement',
    ];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visaId', 'id');
    }

    public function applicantType()
    {
        return $this->belongsTo(VisaApplicantType::class, 'applicantTypeId', 'id');
    }
}
