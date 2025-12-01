<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImagePathHelper
{
    /**
     * Get the correct storage URL for an image path
     * Handles spaces in filenames and verifies file existence
     * 
     * @param string|null $path The file path from database
     * @param string $disk The storage disk (default: 'public')
     * @param string|null $fallback Fallback image path if file doesn't exist
     * @return string|null
     */
    public static function getImageUrl(?string $path, string $disk = 'public', ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback ? asset($fallback) : null;
        }

        // Remove any leading slashes
        $path = ltrim($path, '/');

        // Check if file exists
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->url($path);
        }

        // Try URL encoding the filename (handles spaces)
        $encodedPath = self::encodeFilename($path);
        if ($encodedPath !== $path && Storage::disk($disk)->exists($encodedPath)) {
            return Storage::disk($disk)->url($encodedPath);
        }

        // Try with spaces replaced by underscores
        $underscorePath = str_replace(' ', '_', $path);
        if (Storage::disk($disk)->exists($underscorePath)) {
            return Storage::disk($disk)->url($underscorePath);
        }

        // Try with spaces replaced by dashes
        $dashPath = str_replace(' ', '-', $path);
        if (Storage::disk($disk)->exists($dashPath)) {
            return Storage::disk($disk)->url($dashPath);
        }

        // Log missing image
        \Log::warning('Image not found in storage', [
            'original_path' => $path,
            'disk' => $disk
        ]);

        return $fallback ? asset($fallback) : null;
    }

    /**
     * Encode only the filename part of a path (not the directory)
     * 
     * @param string $path
     * @return string
     */
    private static function encodeFilename(string $path): string
    {
        $parts = explode('/', $path);
        $filename = array_pop($parts);
        $encodedFilename = rawurlencode($filename);
        $parts[] = $encodedFilename;
        
        return implode('/', $parts);
    }

    /**
     * Sanitize filename by removing/replacing problematic characters
     * 
     * @param string $filename
     * @return string
     */
    public static function sanitizeFilename(string $filename): string
    {
        // Get file extension
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);

        // Replace spaces with underscores
        $name = str_replace(' ', '_', $name);
        
        // Remove special characters except underscores, dashes, and dots
        $name = preg_replace('/[^A-Za-z0-9_\-.]/', '', $name);
        
        // Remove multiple consecutive underscores/dashes
        $name = preg_replace('/[_-]+/', '_', $name);
        
        // Trim underscores/dashes from start and end
        $name = trim($name, '_-');

        return $name . ($extension ? '.' . $extension : '');
    }

    /**
     * Check if an image exists in storage
     * 
     * @param string|null $path
     * @param string $disk
     * @return bool
     */
    public static function imageExists(?string $path, string $disk = 'public'): bool
    {
        if (empty($path)) {
            return false;
        }

        $path = ltrim($path, '/');
        return Storage::disk($disk)->exists($path);
    }

    /**
     * Get image URL with WebP fallback support
     * 
     * @param string|null $path
     * @param string $disk
     * @param string|null $fallback
     * @return string|null
     */
    public static function getImageUrlWithWebP(?string $path, string $disk = 'public', ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback ? asset($fallback) : null;
        }

        // Try WebP version first
        $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $path);
        if ($webpPath !== $path && Storage::disk($disk)->exists($webpPath)) {
            return Storage::disk($disk)->url($webpPath);
        }

        // Fall back to original
        return self::getImageUrl($path, $disk, $fallback);
    }
}
