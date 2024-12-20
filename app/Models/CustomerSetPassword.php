<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerSetPassword extends Model
{
    use HasFactory;
    protected $table = 'customerSetPasswords';
    
    protected $fillable = [
        'userId',
        'token',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'userId', 'id');
    }
}
