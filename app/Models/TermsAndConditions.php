<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Te7aHoudini\LaravelTrix\Traits\HasTrixRichText;

class TermsAndConditions extends Model
{
    use HasFactory, HasTrixRichText;

    protected $table = 'termsAndConditions';

    protected $fillable = [
        'hotelId',
        'title',
        'termsAndConditions',
        'status',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
}
