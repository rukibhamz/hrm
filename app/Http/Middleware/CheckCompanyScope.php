<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyScope
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // If the user doesn't have a company_id, they shouldn't be here in this multi-tenant setup
            if (empty($user->company_id)) {
                auth()->logout();
                return redirect()->route('login')->with('error', 'Unauthorized: No company context found.');
            }

            // Optional: You could set a global config or tenant object here
            // For now, the Multitenant trait handles the scoping automatically.
        }

        return $next($request);
    }
}
