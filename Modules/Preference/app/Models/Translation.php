<?php

namespace Modules\Preference\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Preference\Database\Factories\TranslationFactory;

class Translation extends Model
{

    protected $guarded = [];

   public static function boot()
   {
       parent::boot();
       self::creating(function ($model) {
          $model->key = $model->text;
       });
       self::updating(function ($model) {
          $model->key = $model->text;
       });
   }
}
