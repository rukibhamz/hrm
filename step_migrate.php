<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

try {
    echo "Starting step-by-step migration...\n";
    $files = glob(database_path('migrations/*.php'));
    sort($files);

    foreach ($files as $file) {
        $filename = basename($file);
        echo "Attempting: $filename ... ";
        $exitCode = Artisan::call('migrate', [
            '--path' => 'database/migrations/' . $filename,
            '--force' => true,
        ]);
        
        if ($exitCode === 0) {
            echo "SUCCESS\n";
        } else {
            echo "FAILED\n";
            echo "Error Output: " . Artisan::output() . "\n";
            break;
        }
    }
} catch (\Exception $e) {
    echo "\nEXCEPTION: " . $e->getMessage() . "\n";
}
echo "Migration check finished.\n";
