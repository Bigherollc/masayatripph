<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visa extends Model
{
    use HasFactory;

    protected $fillable = [
        'visaTypeId',
        'voucherId',
        'merchantId',
        'country',
        'visaFee',
        'processingFee',
    ];

    public function visaType()
    {
        return $this->belongsTo(VisaType::class, 'visaTypeId', 'id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function merchantId()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }

    public function transactionVisaDetail()
    {
        return $this->hasMany(TransactionVisaDetails::class, 'visaId', 'id');
    }

    public function visaStep()
    {
        return $this->hasOne(VisaStep::class, 'visaId', 'id');
    }

    public function visaRequirement()
    {
        return $this->hasOne(VisaRequirement::class, 'visaId', 'id');
    }

    public function visaApplicationForm()
    {
        return $this->hasMany(VisaApplicationForm::class, 'visaId', 'id');
    }
}
