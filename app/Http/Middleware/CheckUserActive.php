<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserActive
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {

            // Pengecekan lama
            if (Auth::user()->is_active == 0) {
                Auth::logout();

                return redirect('/')->with('error', 'Akun tidak aktif karena cabang dinonaktifkan.');
            }

            // Tambahan baru
            if (Auth::user()->status == 'Nonaktif') {
                Auth::logout();

                return redirect('/')->with('error', 'Akun Anda telah dinonaktifkan oleh Super Admin.');
            }
        }

        return $next($request);
    }
}