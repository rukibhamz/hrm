<?php
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Artisan;

try {
    echo "Attempting to run RolesAndPermissionsSeeder directly...\n";
    $seeder = new RolesAndPermissionsSeeder();
    $seeder->run();
    echo "Seeder finished successfully (RolesAndPermissionsSeeder)\n";
} catch (\Exception $e) {
    echo "ERROR in RolesAndPermissionsSeeder: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
