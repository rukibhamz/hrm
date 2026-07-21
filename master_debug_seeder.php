<?php
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

try {
    echo "Running RolesAndPermissionsSeeder logic...\n";
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    $permissions = [
        'view departments', 'manage departments',
        'view designations', 'manage designations',
        'view employees', 'manage employees',
        'view attendance', 'manage attendance',
        'view leave', 'manage leave', 'approve leave',
        'view payroll', 'manage payroll',
        'view performance', 'manage performance',
        'manage settings', 'view audit logs'
    ];

    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }
    Role::findOrCreate('Super Admin', 'web')->givePermissionTo(Permission::all());
    Role::findOrCreate('HR', 'web')->givePermissionTo(['view departments', 'manage departments', 'view designations', 'manage designations', 'view employees', 'manage employees', 'view attendance', 'manage attendance', 'view leave', 'manage leave', 'approve leave', 'view payroll', 'manage payroll', 'view performance', 'manage performance', 'manage settings']);
    Role::findOrCreate('Manager', 'web')->givePermissionTo(['view departments', 'view designations', 'view employees', 'view attendance', 'view leave', 'approve leave', 'view performance', 'manage performance']);
    Role::findOrCreate('Employee', 'web')->givePermissionTo(['view attendance', 'view leave', 'view performance']);
    echo "Roles and Permissions created.\n";

    echo "Running DatabaseSeeder logic...\n";
    $company = Company::create([
        'name' => 'WhisperHRM Demo',
        'slug' => 'whisper-demo',
        'settings' => ['timezone' => 'UTC', 'currency' => 'USD']
    ]);
    echo "Company created: " . $company->id . "\n";

    $admin = User::create([
        'company_id' => $company->id,
        'name' => 'Super Admin',
        'email' => 'admin@whisperhrm.com',
        'password' => Hash::make('password'),
    ]);
    echo "Admin created: " . $admin->id . "\n";

    $admin->assignRole('Super Admin');
    echo "Role assigned to Admin.\n";

    echo "SEEDING SUCCESSFUL\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
