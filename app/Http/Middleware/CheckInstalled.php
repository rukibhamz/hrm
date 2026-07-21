<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing')) {
            return $next($request);
        }

        $isInstalled = file_exists(storage_path('installed'));

        // If app is installed and user tries to access installer, redirect to home
        if ($isInstalled && $request->is('install*')) {
            return redirect('/');
        }

        // If app is NOT installed and user tries to access anything else, redirect to installer
        if (! $isInstalled && ! $request->is('install*')) {
            return redirect()->route('install.welcome');
        }

        return $next($request);
    }
}
