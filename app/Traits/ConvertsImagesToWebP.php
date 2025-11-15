<?php

namespace App\Traits;

use App\Services\WebPConverterService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait ConvertsImagesToWebP
{
    /**
     * Store file and automatically convert to WebP
     * 
     * @param UploadedFile $file
     * @param string $path
     * @param string $disk
     * @return string Stored file path
     */
    protected function storeWithWebP(UploadedFile $file, string $path, string $disk = 'public'): string
    {
        // Store original file
        $storedPath = $file->store($path, $disk);
        
        // Auto-convert to WebP asynchronously
        WebPConverterService::convertAsync($storedPath);
        
        return $storedPath;
    }

    /**
     * Store file with custom name and automatically convert to WebP
     * 
     * @param UploadedFile $file
     * @param string $path
     * @param string $name
     * @param string $disk
     * @return string Stored file path
     */
    protected function storeAsWithWebP(UploadedFile $file, string $path, string $name, string $disk = 'public'): string
    {
        // Store original file
        $storedPath = $file->storeAs($path, $name, $disk);
        
        // Auto-convert to WebP asynchronously
        WebPConverterService::convertAsync($storedPath);
        
        return $storedPath;
    }

    /**
     * Put file content to disk and automatically convert to WebP
     * 
     * @param string $path
     * @param mixed $contents
     * @param string $disk
     * @return string|bool
     */
    protected function putWithWebP(string $path, $contents, string $disk = 'public'): string|bool
    {
        // Store file
        $result = Storage::disk($disk)->put($path, $contents);
        
        if ($result) {
            // Auto-convert to WebP asynchronously
            WebPConverterService::convertAsync($path);
        }
        
        return $result;
    }
}
