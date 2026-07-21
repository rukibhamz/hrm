<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function describeTable($tableName) {
    echo "\nTable: $tableName\n";
    try {
        $columns = DB::select("DESCRIBE `$tableName` ");
        foreach ($columns as $column) {
            echo " - " . $column->Field . " (" . $column->Type . ") " . ($column->Null == 'YES' ? 'NULL' : 'NOT NULL') . " " . $column->Key . " " . $column->Default . "\n";
        }
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

describeTable('users');
describeTable('sessions');
describeTable('personal_access_tokens');
