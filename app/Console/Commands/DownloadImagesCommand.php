<?php

namespace App\Console\Commands;

use App\Jobs\DownloadImageJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DownloadImagesCommand extends Command
{
    protected $signature = 'download:image {--model=} {--column=} {--disk=s3} {--path=storage/images}';
    protected $description = 'Queue the download of images from a model and column';

    public function handle()
    {
        $modelClass = $this->option('model');
        $column = $this->option('column');
        $disk = $this->option('disk');
        $localPath = $this->option('path');

        if (!class_exists($modelClass)) {
            $this->error("Model $modelClass does not exist.");
            return;
        }

        $images = $modelClass::all()->pluck($column)->flatten()->filter();

        if ($images->isEmpty()) {
            $this->warn('No images found.');
            return;
        }

        $this->info("Queuing " . $images->count() . " images for download...");

        foreach ($images as $image) {

            DownloadImageJob::dispatch($disk, $image, $localPath);
        }

        $this->info('✅ Download jobs queued successfully.');
    }
}
