<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Role hierarchy check
        $roleHierarchy = [
            'customer' => ['customer'],
            'manager' => ['manager', 'admin', 'superadmin'],
            'admin' => ['admin', 'superadmin'],
            'superadmin' => ['superadmin'],
        ];

        if (!in_array($user->role, $roleHierarchy[$role] ?? [])) {
            // Redirect to appropriate dashboard based on user role
            return redirect()->route($user->role . '.dashboard');
        }

        return $next($request);
    }
}
