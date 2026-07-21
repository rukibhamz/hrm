<?php
use Illuminate\Support\Facades\DB;

DB::statement('SET FOREIGN_KEY_CHECKS = 0');
$tables = DB::connection()->select('SHOW TABLES');
foreach ($tables as $table) {
    $name = array_values((array)$table)[0];
    DB::statement("DROP TABLE `$name` CASCADE");
    echo "Dropped $name\n";
}
DB::statement('SET FOREIGN_KEY_CHECKS = 1');
echo "All tables dropped.\n";
