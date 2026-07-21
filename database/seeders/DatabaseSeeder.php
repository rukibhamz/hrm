<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $company = Company::create([
            'name' => 'WhisperHRM Demo',
            'slug' => 'whisper-demo',
            'settings' => ['timezone' => 'UTC', 'currency' => 'USD']
        ]);

        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Super Admin',
            'email' => 'admin@whisperhrm.com',
            'password' => Hash::make('password'),
        ]);

        $admin->assignRole('Super Admin');

        // Add more seeders as needed
    }
}
