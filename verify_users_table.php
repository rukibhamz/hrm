<?php
$columns = DB::select('SHOW COLUMNS FROM users');
foreach ($columns as $column) {
    echo $column->Field . " - " . $column->Type . "\n";
}
