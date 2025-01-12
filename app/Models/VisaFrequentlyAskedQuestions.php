<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaFrequentlyAskedQuestions extends Model
{
    use HasFactory;

    protected $table = 'visaFrequentlyAskedQuestions';

    protected $fillable = [
        'question',
        'answer',
        'status',
    ];
}
