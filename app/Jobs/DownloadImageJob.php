<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class DownloadImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $disk;
    protected $imagePath;
    protected $localPath;

    public function __construct($disk, $imagePath, $localPath)
    {
        $this->disk = $disk;
        $this->imagePath = $imagePath;
        $this->localPath = $localPath;
    }

    public function handle()
    {
        // Generate temporary URL
        $temporaryUrl = Storage::disk($this->disk)->temporaryUrl(
            $this->imagePath,
            now()->addHour()
        );

        // Download file from temporary URL
        $response = Http::get($temporaryUrl);


        if ($response->successful()) {
            $fileName = basename($this->imagePath);

            $localFilePath = base_path().'/'.$this->localPath . '/' . $fileName;


            file_put_contents($localFilePath, $response->body());
        }
    }
}
