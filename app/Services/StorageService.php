<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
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
            // Check if options exist for the specific disk
            $diskOptions = $options[$storage->disk] ?? [];

            // Handle local storage differently
            if ($storage->driver === 'local') {
                Config::set("filesystems.disks.{$storage->disk}", [
                    'driver' => 'local',
                    'root' => storage_path('app/public'),
                    'url' => env('APP_URL').'/storage',
                    'visibility' => 'public',
                ]);
            } else {
                Config::set("filesystems.disks.{$storage->disk}", [
                    'driver' => $storage->driver,
                    'endpoint' => $storage->endpoint ?? null,
                    'key' => $storage->key ?? null,
                    'secret' => $storage->secret ?? null,
                    'region' => $diskOptions['region'] ?? $storage->region ?? null,
                    'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
                ]);
            }

            $storedPath = Storage::disk($storage->disk)->put($filePath, $fileContent);
        }

        // Auto-convert to WebP for local storage
        if ($storedPath) {
            WebPConverterService::convertAsync($storedPath);
        }

        return $filePath;
    }

    public static function getTemporaryUrl(string $filePath, array $options = []): string
    {
        if (empty($filePath)) {
            return asset('assets/images/sample.jpg');
        }

        // Cache the default storage settings for 1 hour to avoid repeated DB queries
        $storage = Cache::remember('default_storage_setting', 3600, function () {
            return StorageSetting::where('default', 1)->first();
        });
        
        if (!$storage) {
            return asset('assets/images/sample.jpg');
        }

        // For local storage, check for WebP version first, then return asset URL
        if ($storage->driver === 'local' || $storage->disk === 'public') {
            // Check if WebP version exists
            $webpPath = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $filePath);
            if ($webpPath !== $filePath && file_exists(storage_path('app/public/' . $webpPath))) {
                return asset('storage/' . $webpPath);
            }
            return asset('storage/' . $filePath);
        }

        // Check if we're in local environment - skip S3 operations entirely
        if (env('APP_ENV') === 'local') {
            // Check for WebP version first
            $webpPath = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $filePath);
            if ($webpPath !== $filePath && file_exists(storage_path('app/public/' . $webpPath))) {
                return asset('storage/' . $webpPath);
            }
            return asset('storage/' . $filePath);
        }

        // Apply cloud storage options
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

        // Handle local storage differently
        if ($storage->driver === 'local' || $storage->disk === 'public') {
            Config::set("filesystems.disks.{$storage->disk}", [
                'driver' => 'local',
                'root' => storage_path('app/public'),
                'url' => env('APP_URL').'/storage',
                'visibility' => 'public',
            ]);
        } else {
            Config::set("filesystems.disks.{$storage->disk}", [
                'driver' => $storage->driver,
                'endpoint' => $storage->endpoint ?? null,
                'key' => $storage->key ?? null,
                'secret' => $storage->secret ?? null,
                'region' => $diskOptions['region'] ?? $storage->region ?? null,
                'bucket' => $diskOptions['bucket'] ?? $storage->bucket ?? null,
            ]);
        }

        $disk = Storage::disk($storage->disk);

        if (empty($filePath) || !$disk->exists($filePath)) {
            abort(404, 'Requested file does not exist.');
        }

        return $disk->download($filePath);
    }

}
