<?php
function getImageResource($imagePath): string
{
   return \App\Services\StorageService::getTemporaryUrl($imagePath);
}
