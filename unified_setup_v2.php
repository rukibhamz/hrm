<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "STEP 1: Purging database...\n";
    DB::statement('SET FOREIGN_KEY_CHECKS = 0');
    $tables = DB::select('SHOW TABLES');
    foreach ($tables as $table) {
        $name = array_values((array)$table)[0];
        Schema::drop($name);
        echo "Dropped $name\n";
    }
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    echo "Database cleared.\n";

    echo "STEP 2: Running migrations...\n";
    $exitMigrate = Artisan::call('migrate', ['--force' => true]);
    echo "Migrate Output: " . Artisan::output() . "\n";

    echo "STEP 3: Running seeders...\n";
    $exitSeed = Artisan::call('db:seed', ['--force' => true]);
    echo "Seed Output: " . Artisan::output() . "\n";

    echo "STEP 4: Verifying data...\n";
    $companyCount = \App\Models\Company::count();
    $userCount = \App\Models\User::count();
    $roleCount = \App\Models\Role::count();
    $sessionExists = Schema::hasTable('sessions') ? 'YES' : 'NO';
    
    echo "Companies: $companyCount\n";
    echo "Users: $userCount\n";
    echo "Roles: $roleCount\n";
    echo "Sessions Table: $sessionExists\n";

    if ($userCount > 0) {
        $u = \App\Models\User::first();
        echo "First User: " . $u->email . " (ID: " . $u->id . ")\n";
        echo "Roles: " . implode(', ', $u->getRoleNames()->toArray()) . "\n";
    }
    
} catch (\Exception $e) {
    echo "CRITICAL ERROR: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
