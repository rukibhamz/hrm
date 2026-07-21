<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

DB::statement('SET FOREIGN_KEY_CHECKS = 0');
$tablesBefore = DB::select('SHOW TABLES');
echo "Tables before: " . count($tablesBefore) . "\n";

foreach ($tablesBefore as $table) {
    $tableName = array_values((array)$table)[0];
    Schema::drop($tableName);
    echo "Dropped $tableName\n";
}

$tablesAfter = DB::select('SHOW TABLES');
echo "Tables after: " . count($tablesAfter) . "\n";
DB::statement('SET FOREIGN_KEY_CHECKS = 1');
