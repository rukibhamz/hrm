<?php
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

try {
    echo "Attempting to create Company...\n";
    $company = Company::create([
        'name' => 'WhisperHRM Demo',
        'slug' => 'whisper-demo',
        'settings' => ['timezone' => 'UTC', 'currency' => 'USD']
    ]);
    echo "Company created: " . $company->id . " (" . $company->name . ")\n";

    echo "Attempting to create Super Admin user...\n";
    $admin = User::create([
        'company_id' => $company->id,
        'name' => 'Super Admin',
        'email' => 'admin@whisperhrm.com',
        'password' => Hash::make('password'),
    ]);
    echo "Admin created: " . $admin->id . " (" . $admin->email . ")\n";

    echo "Assigning role to Admin...\n";
    $admin->assignRole('Super Admin');
    echo "Role assigned.\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
