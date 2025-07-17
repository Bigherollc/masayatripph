<?php

namespace Modules\MenuPlus\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\MenuPlus\Models\MenuElement;
use Modules\MenuPlus\Models\MenuElementMetadata as ModelsMenuElementMetadata;

class MenuElementMetadata
{
    public function add(MenuElement $element, string $name, mixed $payload): void
    {
        $metadata = ModelsMenuElementMetadata::where('menu_element_id', $element->id)->where('name', $name)->first();

        if (!$metadata) {
            ModelsMenuElementMetadata::create([
                'menu_element_id' => $element->id,
                'name' => $name,
                'payload' => json_encode($payload),
            ]);
        }
    }

    public function update(MenuElement $element, string $name, mixed $payload, bool $create = true): void
    {
        $metadata = ModelsMenuElementMetadata::where('menu_element_id', $element->id)->where('name', $name)->first();

        if ($metadata) {
            $metadata->payload = json_encode($payload);
            $metadata->update();
        } else {
            if ($create) {
                $this->add($element, $name, $payload);
            }
        }
    }

    public function set(MenuElement $element, array $metadata): void
    {
        foreach ($metadata as $key => $value) {
            if (gettype($value) === 'object' && is_uploaded_file($value)) {
                $filename = $this->getSafeFilename($value);
                $localStoragePath = $this->getLocalStoragePath();
                Storage::put("{$localStoragePath}/filename.dat", $filename, [
                    'visibility' => 'public',
                    'directory_visibility' => 'public',
                ]);
                $localPath = Storage::putFileAs($localStoragePath, $value, $filename, [
                    'visibility' => 'public',
                    'directory_visibility' => 'public',
                ]);
                $value = str_replace('public/', '', $localPath);
                $this->update($element, $key, $value);
            } else {
                $this->update($element, $key, $value);
            }
        }
    }

    protected function getLocalStoragePath()
    {
        return "public/menu/icons";
    }

    protected function getSafeFilename($file)
    {
        $stamp = Carbon::now()->format('YmdHis');
        $uid = $stamp . Str::random();
        $ext = pathinfo($file->getClientOriginalName())['extension'];

        return "{$uid}.{$ext}";
    }
}
