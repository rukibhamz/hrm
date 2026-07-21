<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\Role;
use App\Models\Permission as CustomPermission; // Or just use App\Models\Permission directly

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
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
            \App\Models\Permission::findOrCreate($permission, 'web');
        }

        // Create roles and assign permissions
        \App\Models\Role::findOrCreate('Super Admin', 'web')->givePermissionTo(\App\Models\Permission::all());
        
        \App\Models\Role::findOrCreate('HR', 'web')->givePermissionTo([
            'view departments', 'manage departments',
            'view designations', 'manage designations',
            'view employees', 'manage employees',
            'view attendance', 'manage attendance',
            'view leave', 'manage leave', 'approve leave',
            'view payroll', 'manage payroll',
            'view performance', 'manage performance',
            'manage settings'
        ]);

        \App\Models\Role::findOrCreate('Manager', 'web')->givePermissionTo([
            'view departments',
            'view designations',
            'view employees',
            'view attendance',
            'view leave', 'approve leave',
            'view performance', 'manage performance'
        ]);

        \App\Models\Role::findOrCreate('Employee', 'web')->givePermissionTo([
            'view attendance',
            'view leave',
            'view performance'
        ]);
    }
}
