<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Modules\StorageSetting\Models\StorageSetting;

class StorageService
{
    public static function storeToMultipleDisk($filePath, $fileContent): string
    {

        $activeDisks = StorageSetting::where('active', 1)->get();


        foreach ($activeDisks as $storage) {
            Config::set("filesystems.disks.{$storage->disk}", [
                'driver' => $storage->driver,
                'endpoint' => $storage->endpoint ?? null,
                'key' => $storage->key ?? null,
                'secret' => $storage->secret ?? null,
                'region' => $storage->region ?? null,
                'bucket' => $storage->bucket ?? null,
            ]);

            $filePath = Storage::disk($storage->disk)->put($filePath, $fileContent);

        }

        return $filePath;
    }

    public static function getTemporaryUrl($filePath)
    {
        $storage = StorageSetting::where('default', 1)->first();

        Config::set("filesystems.disks.{$storage->disk}", [
            'driver' => $storage->driver,
            'endpoint' => $storage->endpoint ?? null,
            'key' => $storage->key ?? null,
            'secret' => $storage->secret ?? null,
            'region' => $storage->region ?? null,
            'bucket' => $storage->bucket ?? null,
        ]);
        return Storage::disk($storage->disk)->temporaryUrl(
            $filePath,
            now()->addHour()
        );
    }

}
