<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class InstallerController extends Controller
{
    public function debug()
    {
        return response()->json([
            'app_url_config' => config('app.url'),
            'url_install' => url('/install'),
            'route_install' => route('install.welcome'),
            'request_root' => request()->root(),
            'request_url' => request()->url(),
        ]);
    }

    public function welcome()
    {
        return view('installer.welcome');
    }

    public function requirements()
    {
        $requirements = [
            'PHP Version >= 8.1' => version_compare(phpversion(), '8.1.0', '>='),
            'bcmath' => extension_loaded('bcmath'),
            'ctype' => extension_loaded('ctype'),
            'json' => extension_loaded('json'),
            'mbstring' => extension_loaded('mbstring'),
            'openssl' => extension_loaded('openssl'),
            'pdo' => extension_loaded('pdo'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
            '.env Writable' => is_writable(base_path('.env')),
            'storage Writable' => is_writable(storage_path()),
            'bootstrap/cache Writable' => is_writable(base_path('bootstrap/cache')),
        ];

        $allMet = !in_array(false, $requirements);

        return view('installer.requirements', compact('requirements', 'allMet'));
    }

    public function database()
    {
        return view('installer.database');
    }

    public function setupDatabase(Request $request)
    {
        $request->validate([
            'db_host' => 'required',
            'db_port' => 'required',
            'db_database' => 'required',
            'db_username' => 'required',
        ]);

        try {
            // Test connection
            $link = @mysqli_connect(
                $request->db_host,
                $request->db_username,
                $request->db_password,
                $request->db_database,
                $request->db_port
            );

            if (!$link) {
                return back()->withErrors(['connection' => 'Could not connect to database: ' . mysqli_connect_error()]);
            }
            mysqli_close($link);

            // Write to .env
            $this->updateEnv([
                'DB_HOST' => $request->db_host,
                'DB_PORT' => $request->db_port,
                'DB_DATABASE' => $request->db_database,
                'DB_USERNAME' => $request->db_username,
                'DB_PASSWORD' => $request->db_password,
            ]);

            return redirect()->route('install.admin');

        } catch (\Exception $e) {
            return back()->withErrors(['connection' => $e->getMessage()]);
        }
    }

    public function admin()
    {
        return view('installer.admin');
    }

    public function setupAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        try {
            // 1. Run Migrations
            Artisan::call('migrate:fresh', ['--force' => true]);
            
            // 2. Seed Roles
            Artisan::call('db:seed', ['--class' => 'RoleSeeder', '--force' => true]);

            // 3. Create Super Admin
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);

            $user->assignRole('Super Admin');

            // 4. Create Installed Flag
            File::put(storage_path('installed'), 'Date: ' . now());

            return redirect('/dashboard');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Installation failed: ' . $e->getMessage()]);
        }
    }

    protected function updateEnv($data)
    {
        $path = base_path('.env');
        if (file_exists($path)) {
            $currentEnv = file_get_contents($path);
            foreach ($data as $key => $value) {
                $value = '"' . trim($value) . '"'; // Quote values
                $keyPosition = strpos($currentEnv, "{$key}=");
                $endOfLinePosition = strpos($currentEnv, "\n", $keyPosition);
                $oldLine = substr($currentEnv, $keyPosition, $endOfLinePosition - $keyPosition);

                if ($keyPosition !== false) {
                    $currentEnv = str_replace($oldLine, "{$key}={$value}", $currentEnv);
                } else {
                    $currentEnv .= "\n{$key}={$value}";
                }
            }
            file_put_contents($path, $currentEnv);
        }
    }
}
