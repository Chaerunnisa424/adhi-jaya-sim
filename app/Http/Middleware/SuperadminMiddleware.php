<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperadminMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Super Admin') {
            return redirect('/superadmin-login')
                ->with('error', 'Akses hanya untuk Super Admin');
        }

        return $next($request);
    }
}