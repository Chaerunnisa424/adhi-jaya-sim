<?php

namespace App\Http\Controllers;

use App\Models\User; // ✅ sudah benar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $data = User::with('cabang')->get();
        $cabang = \App\Models\Cabang::whereNull('deleted_at')->get();

        return view('superadmin.user.index', compact('data', 'cabang'));
    }

    /* =========================
       STORE USER
    ========================== */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'username'     => 'required|unique:users,username',
            'password'     => 'required',
            'role'         => 'required',
        ]);

        if ($request->role == 'Admin') {
            $request->validate([
                'id_cabang' => 'required|integer',
            ]);
        }

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'id_cabang'    => $request->role == 'Super Admin'
                ? null
                : $request->id_cabang,
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    /* =========================
       UPDATE USER
    ========================== */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'username'     => 'required|unique:users,username,' . $id . ',id_user',
            'role'         => 'required',
        ]);

        if ($request->role == 'Admin') {
            $request->validate([
                'id_cabang' => 'required|integer',
            ]);
        }

        $user = User::findOrFail($id);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'role'         => $request->role,
            'id_cabang'    => $request->role == 'Super Admin'
                ? null
                : $request->id_cabang,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diupdate.');
    }

    /* =========================
       DELETE USER
    ========================== */
    public function destroy($id)
    {
        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus.');
    }

    /* =========================
       LOGIN SUPERADMIN
    ========================== */
    public function loginSuperadmin(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $password = trim($request->password);

        $user = User::where('username', 'superadmin')->first();

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan');
        }

        if ($user->role !== 'Super Admin') {
            return back()->with('error', 'Bukan Super Admin');
        }

        if (!Hash::check($password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        auth()->login($user);

        return redirect('/superadmin/dashboard');
    }

    /* =========================
       LOGOUT
    ========================== */
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}