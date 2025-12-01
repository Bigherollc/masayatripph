<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Services\ImagePathHelper;

class FixImageFilenamesSeeder extends Seeder
{
    /**
     * Fix image filenames with spaces and update database references
     */
    public function run(): void
    {
        $disk = 'public';
        $fixedCount = 0;
        $errorCount = 0;

        $this->command->info('Starting image filename fix...');
        $this->command->newLine();

        // Get all files in storage
        $allFiles = Storage::disk($disk)->allFiles();
        
        foreach ($allFiles as $filePath) {
            // Skip if no spaces in filename
            if (strpos($filePath, ' ') === false) {
                continue;
            }

            try {
                // Get directory and filename
                $directory = dirname($filePath);
                $filename = basename($filePath);
                
                // Sanitize filename
                $newFilename = ImagePathHelper::sanitizeFilename($filename);
                $newPath = ($directory !== '.' ? $directory . '/' : '') . $newFilename;

                // Skip if same
                if ($newPath === $filePath) {
                    continue;
                }

                // Check if new path already exists
                if (Storage::disk($disk)->exists($newPath)) {
                    $this->command->warn("Skipping {$filePath} - target already exists: {$newPath}");
                    continue;
                }

                // Copy file to new location
                $fileContents = Storage::disk($disk)->get($filePath);
                Storage::disk($disk)->put($newPath, $fileContents);

                $this->command->info("✓ Renamed: {$filePath} → {$newPath}");

                // Update database references
                $this->updateDatabaseReferences($filePath, $newPath);

                // Delete old file
                Storage::disk($disk)->delete($filePath);

                $fixedCount++;

            } catch (\Exception $e) {
                $this->command->error("✗ Error processing {$filePath}: " . $e->getMessage());
                $errorCount++;
            }
        }

        $this->command->newLine();
        $this->command->info("=== Summary ===");
        $this->command->info("Files fixed: {$fixedCount}");
        $this->command->error("Errors: {$errorCount}");
    }

    /**
     * Update database references to the old file path
     */
    private function updateDatabaseReferences(string $oldPath, string $newPath): void
    {
        $updated = 0;

        // Payment Methods
        $count = DB::table('payment_methods')
            ->where('logo', $oldPath)
            ->update(['logo' => $newPath]);
        $updated += $count;

        // Hotel Images
        $count = DB::table('hotelImages')
            ->where('imagePath', $oldPath)
            ->update(['imagePath' => $newPath]);
        $updated += $count;

        // Room Images
        $count = DB::table('roomImages')
            ->where('imagePath', $oldPath)
            ->update(['imagePath' => $newPath]);
        $updated += $count;

        // Voucher Images
        $count = DB::table('voucherImages')
            ->where('imagePath', $oldPath)
            ->update(['imagePath' => $newPath]);
        $updated += $count;

        // Post Media
        $count = DB::table('post_media')
            ->where('file_path', $oldPath)
            ->update(['file_path' => $newPath]);
        $updated += $count;

        // Hotels (contract field)
        $count = DB::table('hotels')
            ->where('contract', $oldPath)
            ->update(['contract' => $newPath]);
        $updated += $count;

        // Coupons
        $count = DB::table('coupons')
            ->where('image', $oldPath)
            ->update(['image' => $newPath]);
        $updated += $count;

        // General Settings (JSON fields)
        $this->updateGeneralSettings($oldPath, $newPath);

        if ($updated > 0) {
            $this->command->line("  → Updated {$updated} database record(s)");
        }
    }

    /**
     * Update general settings JSON fields
     */
    private function updateGeneralSettings(string $oldPath, string $newPath): void
    {
        $settings = DB::table('general_settings')->get();
        
        foreach ($settings as $setting) {
            if (empty($setting->payload)) {
                continue;
            }

            $payload = json_decode($setting->payload, true);
            if (!is_array($payload)) {
                continue;
            }

            $updated = false;
            foreach ($payload as $key => $value) {
                if ($value === $oldPath) {
                    $payload[$key] = $newPath;
                    $updated = true;
                }
            }

            if ($updated) {
                DB::table('general_settings')
                    ->where('id', $setting->id)
                    ->update(['payload' => json_encode($payload)]);
                $this->command->line("  → Updated general_settings (category: {$setting->category})");
            }
        }
    }
}
