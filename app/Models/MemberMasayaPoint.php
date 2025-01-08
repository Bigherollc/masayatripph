<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberMasayaPoint extends Model
{
    use HasFactory;

    protected $table = 'memberMasayaPoints';

    protected $fillable = [
        'userId',
        'masayaPoints',
        'redeemed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
