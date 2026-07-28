<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Users;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = Users::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak terdaftar');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        if ($user->is_active == 0) {
            return back()->with('error', 'Akun tidak aktif');
        }

        Auth::login($user);

        Session::put('id_user', $user->id_user);
        Session::put('username', $user->username);
        Session::put('role', strtolower($user->role));

        // 🔥 REDIRECT BY ROLE
        $role = strtolower($user->role);

        return match ($role) {

            'admin' => redirect('/admin/dashboard'),

            'super admin', 'superadmin' =>
                redirect('/superadmin/dashboard'),

            'supplier' => redirect('/supplier/dashboard'),

            default => back()->with('error', 'Role tidak valid'),
        };
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/');
    }


    public function sendResetLink(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with('success', 'Link reset password sudah dikirim ke email!')
        : back()->with('error', 'Email tidak ditemukan!');
}

public function updatePassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('success', 'Password berhasil direset!')
        : back()->with('error', 'Token tidak valid!');
}
}