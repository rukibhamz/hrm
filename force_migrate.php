<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

try {
    echo "Starting manual migration sequence...\n";
    $files = glob(database_path('migrations/*.php'));
    sort($files);

    foreach ($files as $file) {
        $filename = basename($file);
        echo "Migrating: $filename\n";
        $exitCode = Artisan::call('migrate', [
            '--path' => 'database/migrations/' . $filename,
            '--force' => true,
        ]);
        echo "Exit Code: $exitCode\n";
        echo Artisan::output() . "\n";
    }
    echo "Migrations complete.\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
