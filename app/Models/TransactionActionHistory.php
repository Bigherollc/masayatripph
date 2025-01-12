<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionActionHistory extends Model
{
    use HasFactory;

    protected $table = 'transactionActionHistories';

    protected $fillable = [
        'transactionId',
        'userId',
        'action',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transactionId', 'id');
    }
}
