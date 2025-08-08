<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Modules\StorageSetting\Models\StorageSetting;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Intervention\Image\Facades\Image;
class StorageService
{

    

    public static function storeToMultipleDisk(string $filePath, string $fileContent, array $options = []): string
    {
        $activeDisks = StorageSetting::where('active', 1)->get();
        $storedPath = '';

        foreach ($activeDisks as $storage) {
            // Check if options exist for the specific disk (e.g., 'wasabi')
            $diskOptions = $options[$storage->disk] ?? [];

            Config::set("filesystems.disks.{$storage->disk}", [
                'driver' => $storage->driver,
                'endpoint' => $storage->endpoint ?? null,
                'key' => $storage->key ?? null,
                'secret' => $storage->secret ?? null,
                'region' => $diskOptions['region'] ?? $storage->region ?? null,
                'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
            ]);


            $storedPath = Storage::disk($storage->disk)->put($filePath, $fileContent);
        }

        return $filePath;
    }

    public static function getTemporaryUrl(string $filePath, array $options = []): string
    {
        if (empty($filePath)) {
            return '';
        }

        $storage = StorageSetting::where('default', 1)->first();

        // Apply Wasabi-specific options only if it's the default disk
        $diskOptions = $options[$storage->disk] ?? [];

        Config::set("filesystems.disks.{$storage->disk}", [
            'driver' => $storage->driver,
            'endpoint' => $storage->endpoint ?? null,
            'key' => $storage->key ?? null,
            'secret' => $storage->secret ?? null,
            'region' => $diskOptions['region'] ?? $storage->region ?? null,
            'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
        ]);

        // Check if file exists before generating URL
        if (env('APP_ENV') === 'local') {
            return asset('storage/' . $filePath);
        }
        
        if (!Storage::disk($storage->disk)->exists($filePath)) {
            return '';
        }

        return Storage::disk($storage->disk)->temporaryUrl(
            $filePath,
            now()->addHour()
        );
    }

    public static function download(string $filePath, array $options = []): StreamedResponse
    {
        $storage = StorageSetting::where('default', 1)->firstOrFail();

        $diskOptions = $options[$storage->disk] ?? [];

        Config::set("filesystems.disks.{$storage->disk}", [
            'driver' => $storage->driver,
            'endpoint' => $storage->endpoint ?? null,
            'key' => $storage->key ?? null,
            'secret' => $storage->secret ?? null,
            'region' => $diskOptions['region'] ?? $storage->region ?? null,
            'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
        ]);

        $disk = Storage::disk($storage->disk);

        if (empty($filePath) || !$disk->exists($filePath)) {
            abort(404, 'Requested file does not exist.');
        }

        return $disk->download($filePath);
    }

}
