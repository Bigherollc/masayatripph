<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Content extends Model
{
    use HasFactory;
    protected $table = 'contents';

    protected $fillable = [
        'request_id',
        'request_type',
        'title',
        'description',
        'accomodation',
        'transportation',
        'terms_and_conditions',
        'inclusions',
        'exclusions',
        'cancellation_policy',
        'language',
    ];

    /**
     * One content has many translations
     */
    public function translations()
    {
        return $this->hasMany(ContentTranslation::class);
    }

    /**
     * Get translation by language with fallback
     */
    public function translation($language = null)
    {
        $language = $language ?? app()->getLocale();

        return $this->translations()
            ->where('language', $language)
            ->first();
    }
}
