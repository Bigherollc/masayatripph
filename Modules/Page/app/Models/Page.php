<?php

namespace Modules\Page\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Modules\MediaLibrary\Models\MediaLibrary;
use Modules\Page\Database\Factories\PageFactory;
use Modules\User\Models\User;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'subtitle',
        'keywords',
        'meta_description',
        'body',
        'status',
        'visibility',
        'parent',
        'template',
        'featured_image',
        'author_id',
        'publish_at',
        'slug',
        'product_type',
        'bg_color',
        'bg_image',
        'short_description',
    ];

    protected $casts = [
        'widgets' => 'array',
        'bg_color' => 'array'
    ];

    protected $appends = [
        'permalink','background'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $slug = $model->slug;
            $baseSlug = $slug;
            $counter = 1;


            while (Page::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $model->slug = $slug;
        });
        static::updating(function ($model) {
            $slug = $model->slug;
            $baseSlug = $slug;
            $counter = 1;


            while (Page::where('slug', $slug)->exists()) {
                $page = Page::where('slug', $slug)->first();
                if ($page->id == $model->id) {
                    break;
                } else {
                    $slug = $baseSlug . '-' . $counter++;
                }
            }


            $model->slug = $slug;
        });
    }

    public function rows(){
        return $this->hasOne(PageRow::class,'page_id');
    }

    public function getPermalinkAttribute()
    {
//        return config('app.url') . "/" . $this->permalinkSlug($this->template). "?page-preview=".$this->slug;
        return config('app.url') . "/" . $this->slug;
    }
    public function getBackgroundAttribute()
    {
        $media = MediaLibrary::find((int)$this->bg_image);

        $bg_image = ($media && $media->media && isset($media->media[0])) ? $media->media[0]['original_url'] : null;
        $bg_color = $this->bg_color;
        return [
            'bg_image_url' => $bg_image,
            'bg_color' => $bg_color['code'] ?? null
        ];
    }
    public function getBgImageUrlAttribute(){
        $media = MediaLibrary::find((int)$this->bg_image);
        return ($media && $media->media && isset($media->media[0])) ? $media->media[0]['original_url'] : null;
    }
    public function permalinkSlug($template_id){
        if($template_id){
            return [
                1 => 'actives',
                2 => 'actives',
                3 => 'concepts',
                4 => 'concepts',
                5 => 'formula',
                6 => 'formula',
                7 => 'resources',
                8 => 'resources',
                9 => 'systems',
                10 => 'systems',

            ][$template_id];
        }

        return null;

    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function templateComponent(){
        return $this->belongsTo(Template::class,'template');
    }

    public function scopeOptions($query)
    {
        return $query->select(['id', 'title'])->orderBy('title')->get()->map(function ($page) {
            return [
                'value' => (string)$page->id,
                'label' => $page->title,
            ];
        });
    }

    public function widgets()
    {
        return $this->belongsToMany(Widget::class, 'page_widgets', 'page_id', 'widget_id')
            ->withPivot('section_id');
    }


    public function saveWidgetList(array $widgets, $page_id)
    {
        foreach ($widgets as $widget) {

            if (isset($widget['field_value'])) {

                WidgetField::updateOrCreate(
                    [
                        'widget_id' => $widget['id'],
                        'page_id' => $page_id,
                        'section_id' => $widget['section'],
                    ],
                    [
                        'widget_id' => $widget['id'],
                        'page_id' => $page_id,
                        'section_id' => $widget['section'],
                        'meta' => $widget['field_value']
                    ]);
            }


            $list = WidgetList::query()
                ->where('widget_id', $widget['id'])
                ->where('page_id', $page_id);

            if ($widget['section']) {
                info('has section');
                $list->where('section_id', (int)$widget['section']);
            }

            $list->delete();


            foreach ($widget['selected_items'] as $item) {

                $a = WidgetList::query()
                    ->where('widget_id', $widget['id'])
                    ->where('page_id', $page_id);
                if ($widget['section']) {
                    $a->where('section_id', (int)$widget['section']);
                }
                $a->where('list_id', (int)$item)
                    ->delete();

                WidgetList::create([
                    'widget_id' => $widget['id'],
                    'list_id' => $item,
                    'page_id' => $page_id,
                    'section_id' => $widget['section'],
                ]);
            }
        }

    }

}
