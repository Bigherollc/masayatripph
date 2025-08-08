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
            return asset('assets/images/sample.jpg');
        }

        $storage = StorageSetting::where('default', 1)->first();
        
        if (!$storage) {
            return asset('assets/images/sample.jpg');
        }

        // Check if we're in local environment - skip S3 operations entirely
        if (env('APP_ENV') === 'local') {
            return asset('storage/' . $filePath);
        }

        // Apply Wasabi-specific options only if it's the default disk
        $diskOptions = $options[$storage->disk] ?? [];

        Config::set("filesystems.disks.{$storage->disk}", [
            'driver' => $storage->driver,
            'endpoint' => $storage->endpoint ?? null,
            'key' => $storage->key ?? null,
            'secret' => $storage->secret ?? null,
            'region' => $diskOptions['region'] ?? $storage->region ?? null,
            'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
            'http' => [
                'timeout' => 3,
                'connect_timeout' => 2,
            ],
        ]);

        // Skip file existence check entirely and try to generate URL directly
        // This avoids the expensive exists() call that's causing timeouts
        try {
            // Set a very short timeout for the entire operation
            $timeoutStart = microtime(true);
            
            $url = Storage::disk($storage->disk)->temporaryUrl(
                $filePath,
                now()->addHour()
            );
            
            // If generation takes too long, return placeholder
            if ((microtime(true) - $timeoutStart) > 2) {
                return asset('assets/images/sample.jpg');
            }
            
            return $url;
        } catch (\Exception $e) {
            // If temporary URL generation fails, return placeholder
            return asset('assets/images/sample.jpg');
        }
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
