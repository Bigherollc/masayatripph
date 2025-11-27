<?php

function getImageResource($imagePath): string
{
    // Return placeholder immediately if no image path
    if (empty($imagePath)) {
        return asset('assets/images/sample.jpg');
    }

    // Emergency fallback - if S3_DISABLED is set, always use placeholder
    if (env('S3_DISABLED', false)) {
        return asset('assets/images/sample.jpg');
    }

    // Circuit breaker: if too many failures, bypass S3 entirely
    static $failureCount = 0;
    static $lastFailureTime = null;
    static $failedFiles = [];
    
    // Reset failure count after 5 minutes
    if ($lastFailureTime && (time() - $lastFailureTime) > 300) {
        $failureCount = 0;
        $failedFiles = [];
    }
    
    // If we've had too many failures, use placeholder for all images
    if ($failureCount > 5) { // Reduced threshold
        return asset('assets/images/sample.jpg');
    }
    
    // Simple cache to avoid repeated calls for missing files
    if (isset($failedFiles[$imagePath])) {
        return asset('assets/images/sample.jpg');
    }

    $storage = \Modules\StorageSetting\Models\StorageSetting::where('default',1)->exists();
    if($storage){
        try {
            // Set a very short timeout for the storage operation
            $timeoutStart = microtime(true);
            $maxTimeout = 1; // Reduced to 1 second
            
            $result = \App\Services\StorageService::getTemporaryUrl($imagePath);
            
            // Check if operation took too long
            if ((microtime(true) - $timeoutStart) > $maxTimeout) {
                $failureCount++;
                $lastFailureTime = time();
                $failedFiles[$imagePath] = true;
                return asset('assets/images/sample.jpg');
            }
            
            // If we got a placeholder back, it means the operation failed
            if (strpos($result, 'assets/images/sample.jpg') !== false) {
                $failedFiles[$imagePath] = true;
            }
            
            return $result;
        } catch (\Exception $e) {
            // Increment failure count and cache failed file
            $failureCount++;
            $lastFailureTime = time();
            $failedFiles[$imagePath] = true;
            // Return placeholder image if there's any error
            return asset('assets/images/sample.jpg');
        }
    }
    else{
        return $imagePath ?: asset('assets/images/sample.jpg'); // Return placeholder if no image path
    }
}
function getFileResource($imagePath): string
{
    $storage = \Modules\StorageSetting\Models\StorageSetting::where('default',1)->exists();
    if($storage){
        if($imagePath){
            try {
                return \App\Services\StorageService::getTemporaryUrl($imagePath);
            } catch (\Exception $e) {
                // Return empty string for file resources if error occurs
                return '';
            }
        }
        return '';

    }
    else{
        return $imagePath ?: '';
    }
}
function getPdfResource($pdfPath): string
{
    $storage = \Modules\StorageSetting\Models\StorageSetting::where('default',1)->exists();
    if($storage){
        return \App\Services\StorageService::getTemporaryUrl($pdfPath);
    }
    else{
        return $pdfPath;
    }
}
