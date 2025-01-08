<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberVerificationCode extends Model
{
    use HasFactory;

    protected $table = 'memberVerificationCodes';

    protected $fillable = [
        'userId',
        'otp',
        'expiresAt',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
