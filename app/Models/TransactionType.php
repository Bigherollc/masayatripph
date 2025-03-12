<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionType extends Model
{
    use HasFactory;

    protected $table = 'transactionTypes';

    protected $fillable = [
        'transactionType',
    ];

    public function transactionDeal()
    {
        return $this->hasMany(TransactionDeal::class, 'transactionTypeId', 'id');
    }

    public static function visaTransactionType()
    {
        $transactionType = TransactionType::where('transactionType', 'Visa')->first();

        return $transactionType->id;
    }

    public static function transportationTransactionType()
    {
        $transactionType = TransactionType::where('transactionType', 'Transportation')->first();

        return $transactionType->id;
    }

    public static function travelPackageTransactionType()
    {
        $transactionType = TransactionType::where('transactionType', 'Travel Package')->first();

        return $transactionType->id;
    }

    public static function diningTransactionType()
    {
        return optional(TransactionType::where('transactionType', 'Dining')->first())->id;
    }
}
