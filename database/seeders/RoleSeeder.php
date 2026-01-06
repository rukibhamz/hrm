<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'Super Admin',
            'HR Administrator',
            'HR Assistant',
            'Department Manager',
            'Senior Manager',
            'Executive/C-Level',
            'Employee',
            'Payroll Administrator',
            'Recruitment Manager',
            'Compliance Officer',
            'Finance Viewer',
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }
    }
}
