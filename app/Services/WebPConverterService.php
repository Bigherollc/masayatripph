<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WebPConverterService
{
    /**
     * Convert uploaded image to WebP automatically
     * 
     * @param string $filePath Path to the uploaded file in storage (e.g., 'hotel_images/hotel1.jpg')
     * @param array $options Conversion options
     * @return string|null WebP file path if successful, null otherwise
     */
    public static function convertToWebP(string $filePath, array $options = []): ?string
    {
        // Get full path
        $fullPath = storage_path('app/public/' . $filePath);
        
        // Check if file exists
        if (!file_exists($fullPath)) {
            Log::warning('WebP conversion failed: File not found', ['path' => $fullPath]);
            return null;
        }

        // Check if it's an image
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
            return null; // Not an image we can convert
        }

        // Check minimum file size (default 200KB)
        $minSize = $options['min_size'] ?? 204800;
        if (filesize($fullPath) < $minSize) {
            Log::info('WebP conversion skipped: File too small', [
                'path' => $filePath,
                'size' => filesize($fullPath)
            ]);
            return null;
        }

        // Generate WebP path
        $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $fullPath);
        $relativeWebpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $filePath);

        // Check if WebP already exists
        if (file_exists($webpPath)) {
            Log::info('WebP already exists', ['path' => $relativeWebpPath]);
            return $relativeWebpPath;
        }

        // Determine quality based on file type
        $quality = $extension === 'png' ? ($options['png_quality'] ?? 80) : ($options['jpg_quality'] ?? 75);
        $alphaQuality = $options['alpha_quality'] ?? 85;
        $method = $options['method'] ?? 6;
        $maxWidth = $options['max_width'] ?? 1920;

        // Build cwebp command
        $cwebpPath = $options['cwebp_path'] ?? 'cwebp';
        
        $command = sprintf(
            '%s "%s" -o "%s" -q %d -m %d -resize %d 0',
            $cwebpPath,
            $fullPath,
            $webpPath,
            $quality,
            $method,
            $maxWidth
        );

        // Add alpha quality for PNG
        if ($extension === 'png') {
            $command .= sprintf(' -alpha_q %d', $alphaQuality);
        }

        // Execute conversion
        $command .= ' 2>&1';
        exec($command, $output, $returnCode);

        if ($returnCode === 0 && file_exists($webpPath)) {
            $originalSize = filesize($fullPath);
            $webpSize = filesize($webpPath);
            $savings = round((($originalSize - $webpSize) / $originalSize) * 100, 2);

            Log::info('WebP conversion successful', [
                'original' => $filePath,
                'webp' => $relativeWebpPath,
                'savings' => $savings . '%',
                'original_size' => $originalSize,
                'webp_size' => $webpSize
            ]);

            return $relativeWebpPath;
        }

        Log::error('WebP conversion failed', [
            'path' => $filePath,
            'command' => $command,
            'output' => implode("\n", $output),
            'return_code' => $returnCode
        ]);

        return null;
    }

    /**
     * Convert image asynchronously (for queue processing)
     * 
     * @param string $filePath
     * @param array $options
     * @return void
     */
    public static function convertAsync(string $filePath, array $options = []): void
    {
        // Dispatch job if queue is available, otherwise convert immediately
        if (config('queue.default') !== 'sync') {
            dispatch(function () use ($filePath, $options) {
                self::convertToWebP($filePath, $options);
            })->afterResponse();
        } else {
            self::convertToWebP($filePath, $options);
        }
    }

    /**
     * Check if cwebp is available
     * 
     * @return bool
     */
    public static function isCwebpAvailable(): bool
    {
        exec('cwebp -version 2>&1', $output, $returnCode);
        return $returnCode === 0;
    }
}
