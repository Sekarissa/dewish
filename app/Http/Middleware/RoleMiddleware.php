<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) Auth::user()->role));

        $allowedRoles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        abort_unless(
            count($allowedRoles) > 0 && in_array($userRole, $allowedRoles, true),
            403,
            'You are not authorized to access this page.'
        );

        return $next($request);
    }
}
