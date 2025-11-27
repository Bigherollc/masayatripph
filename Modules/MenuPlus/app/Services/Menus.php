<?php

namespace Modules\MenuPlus\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\MenuPlus\Facades\MenuElementMetadata;
use Modules\MenuPlus\Models\Menu;
use Modules\MenuPlus\Models\MenuElement;
use Modules\MenuPlus\Models\MenuElementMetadata as ModelsMenuElementMetadata;

class Menus
{
    public function get($location)
    {
        return Menu::with(['elements' => function ($query) {
                $query->whereNull('parent_id');
            }])
            ->where('location', $location)
            ->where('active', true)
            ->first();
    }

    public function all()
    {
        return Menu::with('elements')->get();
    }

    public function createMenu($payload)
    {
        $menu = Menu::create($payload + [
            'slug' => Str::slug($payload['name']),
            'type' => 'normal_menu',
        ]);

        if ($menu) {
            if ($menu->active) {
                Menu::query()
                    ->where('id', '<>', $menu->id)
                    ->where('location', $menu->location)
                    ->update([ 'active' => false ]);
                $menu->active = true;
                $menu->update();
            }

            $items = $payload['items'];
            $elements = [];

            foreach ($items as $item) {
                if ($item['type'] == 'link') {
                    $item['link'] = $item['url'];
                }

                $element = $this->addMenuElement($menu, $item);
                $element['depth_value'] = $item['depth'];
                $elements[] = $element;

                MenuElementMetadata::set($element, $item['metadata']);
            }

            for ($i = 0; $i < count($elements); $i++) {
                $element = $elements[$i];

                if ($element['depth_value'] > 0) {
                    $parent_depth = $element['depth_value'] - 1;

                    for ($j = $i; $j >= 0; $j--) {
                        if ($elements[$j]['depth_value'] == $parent_depth) {
                            $element = MenuElement::find($element->id);

                            if ($element) {
                                $element->parent_id = $elements[$j]->id;
                                $element->update();
                                break;
                            }
                        }
                    }
                }
            }
        }

        return $menu->refresh()->load('elements');
    }

    public function updateMenu($menu, $payload)
    {
        $menu->fill(collect($payload)->except('items')->toArray());
        $menu->update();

        $elements = $menu->elements;

        foreach ($elements as $element) {
            $metadata = ModelsMenuElementMetadata::query()
                    ->where('menu_element_id', $element->id)
                    ->where('name', 'icon')
                    ->first();
                
            if ($metadata) {
                $value = encode_html_entities(json_decode($metadata->payload));
                
                if (is_string($value)) {
                    Storage::delete("public/{$value}");
                }
            }
        }

        $menu->elements()->delete();

        if ($menu->active) {
            Menu::query()
                ->where('id', '<>', $menu->id)
                ->where('location', $menu->location)
                ->update([ 'active' => false ]);
            $menu->active = true;
            $menu->update();
        }

        $items = $payload['items'];
        $elements = [];

        foreach ($items as $key => $item) {
            $item['parent_id'] = null;

            if ($item['type'] == 'link') {
                $item['link'] = $item['url'];
            }

            $element = $this->addMenuElement($menu, $item);
            $element['depth_value'] = $item['depth'];
            $elements[] = $element;

            MenuElementMetadata::set($element, $item['metadata']);
        }

        for ($i = 0; $i < count($elements); $i++) {
            $element = $elements[$i];

            if ($element['depth_value'] > 0) {
                $parent_depth = $element['depth_value'] - 1;

                for ($j = $i; $j >= 0; $j--) {
                    if ($elements[$j]['depth_value'] == $parent_depth) {
                        $element = MenuElement::find($element->id);

                        if ($element) {
                            $element->parent_id = $elements[$j]->id;
                            $element->update();
                            break;
                        }
                    }
                }
            }
        }

        return $menu->refresh();
    }

    public function deleteMenu($menu)
    {
        $menu->elements->each->meta->each->delete();
        $menu->elements()->delete();
        
        return $menu->delete();
    }

    protected function addMenuElement($menu, $payload)
    {
        return MenuElement::create($payload + [
            'menu_id' => $menu->id,
        ]);
    }

    public function getMenuElementDepth($element, $depth = 0) {
        if ($element->parent_id != null) {
            $parent = MenuElement::find($element->parent_id);

            if ($parent) {
                $depth = $this->getMenuElementDepth($parent, ++$depth);
            }
        }

        return $depth;
    }

    public function deactivateMenus($location = null)
    {
        Menu::query()
            ->when($location, fn ($query) => $query->where('location', $location))
            ->update([ 'active' => false ]);
    }
}
