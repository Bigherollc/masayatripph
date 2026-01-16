<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentTranslation extends Model
{
    use HasFactory;
    protected $table = 'contents_translations';
    protected $fillable = [
        'content_id',
        'language',
        'title',
        'description',
        'accomodation',
        'transportation',
        'terms_and_conditions',
        'inclusions',
        'exclusions',
        'cancellation_policy',
        'model',
    ];

    /**
     * Translation belongs to content
     */
    public function content()
    {
        return $this->belongsTo(Content::class);
    }
}
