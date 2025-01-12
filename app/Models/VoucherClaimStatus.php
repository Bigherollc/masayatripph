<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherClaimStatus extends Model
{
    use HasFactory;

    protected $table = 'voucherClaimStatus';

    protected $fillable = [
        'claimStatus',
    ];

    public static function getPurchaseStatusId()
    {
        $claimStatus = VoucherClaimStatus::where('claimStatus', 'Purchased')->first();

        return $claimStatus->id;
    }

    public static function getClaimedStatusId()
    {
        $claimStatus = VoucherClaimStatus::where('claimStatus', 'Claimed')->first();

        return $claimStatus->id;
    }
}
