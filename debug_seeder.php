<?php
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

try {
    echo "Attempting to create company...\n";
    $company = Company::create([
        'name' => 'WhisperHRM Demo',
        'slug' => 'whisper-demo',
        'settings' => ['timezone' => 'UTC', 'currency' => 'USD']
    ]);
    echo "Company created: " . $company->id . "\n";

    echo "Attempting to create admin user...\n";
    $admin = User::create([
        'company_id' => $company->id,
        'name' => 'Super Admin',
        'email' => 'admin@whisperhrm.com',
        'password' => Hash::make('password'),
    ]);
    echo "Admin user created: " . $admin->id . "\n";
    echo "Seeding completed successfully!\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
