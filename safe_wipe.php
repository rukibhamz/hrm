<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

try {
    DB::statement('SET FOREIGN_KEY_CHECKS = 0');
    $tables = DB::select('SHOW TABLES');
    $log = "Starting wipe...\n";
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        Schema::drop($tableName);
        $log .= "Dropped $tableName\n";
    }
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    $log .= "Database cleared successfully.\n";
    file_put_contents('wipe_log.txt', $log);
    echo "SUCCESS\n";
} catch (\Exception $e) {
    file_put_contents('wipe_log.txt', "ERROR: " . $e->getMessage());
    echo "FAILURE\n";
}
