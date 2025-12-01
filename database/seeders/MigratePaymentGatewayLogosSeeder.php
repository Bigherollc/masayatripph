<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MigratePaymentGatewayLogosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Migrates payment gateway logos from public/payment_gateway to storage/app/public/payment_gateway
     */
    public function run(): void
    {
        $publicPath = public_path('payment_gateway');
        $storageDisk = 'public';
        $storageFolder = 'payment_gateway';
        
        // Check if public directory exists
        if (!File::exists($publicPath)) {
            $this->command->info('No payment_gateway directory found in public folder.');
            return;
        }
        
        // Create storage directory if it doesn't exist
        if (!Storage::disk($storageDisk)->exists($storageFolder)) {
            Storage::disk($storageDisk)->makeDirectory($storageFolder);
            $this->command->info('Created storage directory: ' . $storageFolder);
        }
        
        // Get all files from public/payment_gateway
        $files = File::files($publicPath);
        $migratedCount = 0;
        
        foreach ($files as $file) {
            $fileName = $file->getFilename();
            $newPath = $storageFolder . '/' . $fileName;
            
            // Copy file to storage
            $fileContents = File::get($file->getPathname());
            Storage::disk($storageDisk)->put($newPath, $fileContents);
            
            $this->command->info("Migrated: {$fileName}");
            $migratedCount++;
        }
        
        // Update database records to use new storage paths
        $paymentMethods = DB::table('payment_methods')
            ->whereNotNull('logo')
            ->where('logo', '!=', '')
            ->get();
        
        foreach ($paymentMethods as $method) {
            $oldPath = $method->logo;
            
            // Skip if already using storage path
            if (str_starts_with($oldPath, 'payment_gateway/')) {
                continue;
            }
            
            // Extract filename from old path
            $fileName = basename($oldPath);
            $newPath = $storageFolder . '/' . $fileName;
            
            // Check if file exists in storage
            if (Storage::disk($storageDisk)->exists($newPath)) {
                DB::table('payment_methods')
                    ->where('id', $method->id)
                    ->update(['logo' => $newPath]);
                
                $this->command->info("Updated database record for: {$method->method}");
            }
        }
        
        $this->command->info("\nMigration Summary:");
        $this->command->info("- Files migrated: {$migratedCount}");
        $this->command->info("- Old location: public/payment_gateway");
        $this->command->info("- New location: storage/app/public/payment_gateway");
        $this->command->warn("\nIMPORTANT: After verifying everything works, you can manually delete the old public/payment_gateway directory.");
    }
}
