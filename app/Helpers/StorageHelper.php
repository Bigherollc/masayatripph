<?php
function getImageResource($imagePath): string
{
    $storage = \Modules\StorageSetting\Models\StorageSetting::where('default',1)->exists();
    if($storage){
        if($imagePath){
            return \App\Services\StorageService::getTemporaryUrl($imagePath);
        }
        return '';

    }
    else{
        return $imagePath;
    }
}
function getFileResource($imagePath): string
{
    $storage = \Modules\StorageSetting\Models\StorageSetting::where('default',1)->exists();
    if($storage){
        if($imagePath){
            return \App\Services\StorageService::getTemporaryUrl($imagePath);
        }
        return '';

    }
    else{
        return $imagePath;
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
