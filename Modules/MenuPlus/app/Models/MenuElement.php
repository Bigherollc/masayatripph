<?php

namespace Modules\MenuPlus\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Blog\Models\Post;
use Modules\MenuPlus\Facades\Menus;
use Modules\Page\Models\Page;

class MenuElement extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'type',
        'element_id',
        'label',
        'icon',
        'link',
        'parent_id',
        'new_tab',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $appends = [
        'title',
        'depth',
        'url',
        'metadata',
        'visible',
    ];

    protected $with = [
        'items',
    ];

    public function title(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->type == 'page') {
                    return $this->page?->title;
                } else if ($this->type == 'post') {
                    return $this->post?->title;
                }
            }
        );
    }

    public function depth(): Attribute
    {
        return Attribute::make(
            get: function () {
                return Menus::getMenuElementDepth($this);
            }
        );
    }

    public function url(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->type == 'link') {
                    return $this->link;
                } else if ($this->type == 'page') {
                    return $this->page->permalink;
                } else if ($this->type == 'post') {
                    return $this->post->permalink;
                }
            }
        );
    }

    public function metadata(): Attribute
    {
        return Attribute::make(
            get: function () {
                $metadata = MenuElementMetadata::where('menu_element_id', $this->id)->get();

                if ($metadata->count() > 0) {
                    return $metadata
                        ->mapWithKeys(function ($item) {
                            if ($item->name == 'icon') {
                                $value = encode_html_entities(json_decode($item->payload));

                                if ($value && is_string($value)) {
                                    return [
                                        $item->name => asset("storage/{$value}"),
                                    ];
                                } else {
                                    return [
                                        $item->name => $value,
                                    ];
                                }
                            } else {
                                return [
                                    $item->name => encode_html_entities(json_decode($item->payload)),
                                ];
                            }
                        })
                        ->toArray();
                }

                return [];
            }
        );
    }

    public function visible(): Attribute
    {
        return Attribute::make(
            get: function () {
                $metadata = MenuElementMetadata::query()
                    ->where('menu_element_id', $this->id)
                    ->where('name', 'target_audience')
                    ->first();

                if ($metadata) {
                    $targetAudience = json_decode($metadata->payload);

                    if ($targetAudience == 'everyone') {
                        return true;
                    } else if ($targetAudience == 'logged-out-users') {
                        return !auth()->check();
                    } else if ($targetAudience == 'logged-in-users') {
                        $user = auth()->user();

                        if ($user) {
                            $metadata = MenuElementMetadata::query()
                                ->where('menu_element_id', $this->id)
                                ->where('name', 'roles')
                                ->first();

                            if ($metadata) {
                                $roles = json_decode($metadata->payload);
                                $role = $user->roles->first();
                                
                                return in_array($role?->id, $roles);
                            }
                        }
                    }
                }

                return false;
            }
        );
    }

    public function meta()
    {
        return $this->hasMany(MenuElementMetadata::class, 'id', 'menu_element_id');
    }

    public function items()
    {
        return $this->hasMany(MenuElement::class, 'parent_id');
    }

    public function page()
    {
        return $this->hasOne(Page::class, 'id', 'element_id');
    }

    public function post()
    {
        return $this->hasOne(Post::class, 'id', 'element_id');
    }
}
