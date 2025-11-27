<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionStatus extends Model
{
    use HasFactory;

    protected $table = 'transactionStatus';

    protected $fillable = [
        'transactionStatus',
    ];

    public function transaction()
    {
        return $this->hasMany(Transaction::class, 'paymentStatus', 'id');
    }

    public static function cart()
    {
        $status = TransactionStatus::where('transactionStatus', 'Added to Cart')->first();

        return $status ? $status->id : null;
    }

    public static function unpaid()
    {
        $status = TransactionStatus::where('transactionStatus', 'Checkout / Unpaid')->first();

        return $status ? $status->id : null;
    }

    public static function paid()
    {
        $status = TransactionStatus::where('transactionStatus', 'Paid')->first();

        return $status ? $status->id : null;
    }

    public static function cancelled()
    {
        $status = TransactionStatus::where('transactionStatus', 'Cancelled')->first();

        return $status ? $status->id : null;
    }

    public static function cancelledByMasaya()
    {
        $status = TransactionStatus::where('transactionStatus', 'Cancelled By Masaya Team')->first();

        return $status ? $status->id : null;
    }

    public static function liked()
    {
        $status = TransactionStatus::where('transactionStatus', 'Add to Likes')->first();

        return $status ? $status->id : null;
    }

    public static function used()
    {
        $status = TransactionStatus::where('transactionStatus', 'Used')->first();

        return $status ? $status->id : null;
    }

    public static function earn()
    {
        $status = TransactionStatus::where('transactionStatus', 'Masaya Point Earned')->first();

        return $status ? $status->id : null;
    }

    public static function forfeited()
    {
        $status = TransactionStatus::where('transactionStatus', 'Forfeited')->first();

        return $status ? $status->id : null;
    }
}
