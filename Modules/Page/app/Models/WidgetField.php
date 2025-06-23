<?php

namespace Modules\Page\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\MediaLibrary\Models\MediaLibrary;
use Modules\Page\Database\Factories\WidgetFieldFactory;

class WidgetField extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'widget_id','page_id','section_id','meta'
    ];

    protected $casts = [
      'meta' => 'array'
    ];

    protected $appends = ['image_url'];

    public static function getImageUrl($image_id){
        $media = MediaLibrary::find((int)$image_id);
        if($media && isset($media['media']) && !empty($media['media'])){
            $image = $media['media'][0];
            return  $image['original_url'];
        }
        return null ;
    }

}
