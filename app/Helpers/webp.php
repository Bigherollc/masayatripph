<?php

if (!function_exists('webp_url')) {
    /**
     * Get WebP URL if exists, otherwise return original
     * 
     * @param string $path Original image path
     * @return string WebP path or original path
     */
    function webp_url(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        // Generate WebP path
        $webpPath = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $path);
        
        // If no extension was replaced, return original
        if ($webpPath === $path) {
            return $path;
        }

        // Check if it's a storage path
        if (str_starts_with($path, 'storage/')) {
            $publicWebpPath = public_path($webpPath);
            if (file_exists($publicWebpPath)) {
                return $webpPath;
            }
        }
        // Check if it's a public path (images/...)
        elseif (str_starts_with($path, 'images/') || str_starts_with($path, 'assets/')) {
            $publicWebpPath = public_path($webpPath);
            if (file_exists($publicWebpPath)) {
                return $webpPath;
            }
        }

        return $path;
    }
}

if (!function_exists('storage_webp')) {
    /**
     * Generate storage URL with WebP support
     * Uses StorageService and returns WebP if available
     * 
     * @param string $filePath File path in storage
     * @return string URL to file (WebP if exists, otherwise original)
     */
    function storage_webp(string $filePath): string
    {
        if (empty($filePath)) {
            return asset('assets/images/sample.jpg');
        }

        // Generate WebP version of the path
        $webpPath = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $filePath);
        
        // Check if WebP exists in storage
        if ($webpPath !== $filePath) {
            $publicWebpPath = storage_path('app/public/' . $webpPath);
            if (file_exists($publicWebpPath)) {
                return asset('storage/' . $webpPath);
            }
        }

        // Return original
        return asset('storage/' . $filePath);
    }
}

if (!function_exists('picture_tag')) {
    /**
     * Generate a <picture> tag with WebP and fallback
     * 
     * @param string $src Original image source
     * @param string $alt Alt text
     * @param string $class CSS classes
     * @param array $attributes Additional attributes
     * @return string HTML picture tag
     */
    function picture_tag(string $src, string $alt = '', string $class = '', array $attributes = []): string
    {
        $webpSrc = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $src);
        
        // Build attributes string
        $attrString = '';
        foreach ($attributes as $key => $value) {
            $attrString .= sprintf(' %s="%s"', $key, htmlspecialchars($value));
        }

        // Check if WebP exists
        $webpExists = false;
        if (str_starts_with($src, 'storage/')) {
            $publicWebpPath = public_path($webpSrc);
            $webpExists = file_exists($publicWebpPath);
        }

        if ($webpExists && $webpSrc !== $src) {
            return sprintf(
                '<picture><source srcset="%s" type="image/webp"><img src="%s" alt="%s" class="%s" loading="lazy" decoding="async"%s></picture>',
                htmlspecialchars($webpSrc),
                htmlspecialchars($src),
                htmlspecialchars($alt),
                htmlspecialchars($class),
                $attrString
            );
        }

        return sprintf(
            '<img src="%s" alt="%s" class="%s" loading="lazy" decoding="async"%s>',
            htmlspecialchars($src),
            htmlspecialchars($alt),
            htmlspecialchars($class),
            $attrString
        );
    }
}
