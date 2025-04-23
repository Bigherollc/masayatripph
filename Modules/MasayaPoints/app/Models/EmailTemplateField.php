<?php

namespace Modules\MasayaPoints\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmailTemplateField  extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'field_name',
        'default_value'
    ];

    // Generate shortcode from field_name
    public function getShortcodeAttribute()
    {
        return '[{{' . strtoupper(str_replace(' ', '_', $this->field_name)) . '}}]';
    }
}
