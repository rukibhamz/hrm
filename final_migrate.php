<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES');
echo "Current tables: " . count($tables) . "\n";

if (count($tables) === 0) {
    echo "Database is empty. Running migrate...\n";
} else {
    echo "Database is NOT empty. Running migrate anyway...\n";
}

$exitCode = Artisan::call('migrate', ['--force' => true]);
echo "Migrate Exit Code: $exitCode\n";
echo "Output: " . Artisan::output() . "\n";

$tablesAfter = DB::select('SHOW TABLES');
echo "Tables after: " . count($tablesAfter) . "\n";
