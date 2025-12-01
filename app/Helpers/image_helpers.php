<?php

if (!function_exists('storage_image')) {
    /**
     * Get storage image URL with automatic fallback
     * 
     * @param string|null $path
     * @param string|null $fallback
     * @param string $disk
     * @return string
     */
    function storage_image(?string $path, ?string $fallback = null, string $disk = 'public'): string
    {
        return \App\Services\ImagePathHelper::getImageUrl($path, $disk, $fallback) ?? '';
    }
}

if (!function_exists('storage_image_webp')) {
    /**
     * Get storage image URL with WebP support
     * 
     * @param string|null $path
     * @param string|null $fallback
     * @param string $disk
     * @return string
     */
    function storage_image_webp(?string $path, ?string $fallback = null, string $disk = 'public'): string
    {
        return \App\Services\ImagePathHelper::getImageUrlWithWebP($path, $disk, $fallback) ?? '';
    }
}

if (!function_exists('image_exists')) {
    /**
     * Check if image exists in storage
     * 
     * @param string|null $path
     * @param string $disk
     * @return bool
     */
    function image_exists(?string $path, string $disk = 'public'): bool
    {
        return \App\Services\ImagePathHelper::imageExists($path, $disk);
    }
}
