<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $dbRole = strtolower(trim(Auth::user()->role));

        // 🔥 mapping role dari route ke format DB
        $roleMap = [
            'admin'      => 'admin',
            'superadmin' => 'super admin',
            'super admin'=> 'super admin',
            'supplier'   => 'supplier',
        ];

        $requiredRole = $roleMap[strtolower($role)] ?? $role;

        if ($dbRole !== $requiredRole) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}