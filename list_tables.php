<?php
foreach(DB::select('SHOW TABLES') as $t) {
    echo array_values((array)$t)[0] . "\n";
}
