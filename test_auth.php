<?php
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

try {
    echo "Testing login for admin@whisperhrm.com...\n";
    $user = User::where('email', 'admin@whisperhrm.com')->first();
    
    if (!$user) {
        throw new \Exception("User not found in database.");
    }
    
    echo "User found: " . $user->id . "\n";
    
    if (Hash::check('password', $user->password)) {
        echo "Password verification: PASSED\n";
        
        Auth::login($user);
        echo "Auth::login() executed successfully.\n";
        
        if (Auth::check()) {
            echo "Auth::check() is TRUE. Current User ID: " . Auth::id() . "\n";
        } else {
            echo "Auth::check() is FALSE after login attempt!\n";
        }
    } else {
        echo "Password verification: FAILED\n";
    }

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "TRACE: " . $e->getTraceAsString() . "\n";
}
