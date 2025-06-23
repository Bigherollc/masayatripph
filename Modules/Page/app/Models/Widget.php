<?php

namespace Modules\Page\Models;

use App\Helpers\WidgetHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Modules\Concept\Models\Concept;
use Modules\Concept\Models\ConceptBook;
use Modules\Page\Database\Factories\WidgetFactory;

class Widget extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'path'];

    protected $casts = [
        'meta' => 'array'
    ];

    protected $appends = [
        'items'
    ];

    protected $hidden = [];

    public function getItemsAttribute()
    {
        return WidgetHelper::getWidgetData($this->meta);
    }

    public function pages()
    {
        return $this->belongsToMany(Page::class);
    }

    public static function getSection($item)
    {
        $widget = self::find($item['id']);

        $widgetData = WidgetHelper::getWidgetData($widget->meta);

        if (is_array($widgetData) && isset($widgetData[1])) {

            if (isset($item['pivot']['section_id'])) {

                return collect($widgetData[1])->where('id', $item['pivot']['section_id'])->first();
            }
        }
        return null;

    }
    public static function getFields($page_id, $widget_id,$section_id)
    {
        $field = WidgetField::query()
            ->where('page_id',$page_id)
            ->where('widget_id',$widget_id)
            ->where('section_id',$section_id)
            ->first();

        $data = $field->meta ?? null;

        if(isset($data['image']) && $data['image']){
            $data['image_url'] = WidgetField::getImageUrl($data['image']);
        }
        if(isset($data['video']) && $data['video']){
            $data['video_url'] = WidgetField::getImageUrl($data['video']);
        }



        return $data ?? collect();
    }

    public static function selectedItems($widget_id, $page_id, $only_id = true, $section_id = null)
    {
        $data = WidgetList::query()
            ->where('widget_id', $widget_id)
            ->where('page_id', $page_id)
            ->when($section_id,function ($query) use ($section_id){
                $query->where('section_id', $section_id);
            })

            ->pluck('list_id');

        if ($only_id) {
            return $data;
        } else {
            $widget = self::find($widget_id);
            if (!$widget) {
                return collect();
            }
            $widgetData = WidgetHelper::getWidgetData($widget->meta);

            if (is_array($widgetData) && isset($widgetData[0])) {
                return collect($widgetData[0])->whereIn('id', $data);
            } else {
                return collect($widgetData)->whereIn('id', $data);
            }

        }


    }


}
