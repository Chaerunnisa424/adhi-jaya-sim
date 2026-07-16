<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $data = User::withTrashed()
            ->with('cabang')
            ->where('role', '!=', 'Super Admin')
            ->get();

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
            'email'        => 'nullable|email|unique:users,email',
            'password'     => 'required',
            'id_cabang'    => 'required|integer',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'Admin',
            'id_cabang'    => $request->id_cabang,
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
            'email'        => 'nullable|email|unique:users,email,' . $id . ',id_user',
            'id_cabang'    => 'required|integer',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'id_cabang'    => $request->id_cabang,
        ];

        if (!empty($request->password)) {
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
        $user = User::findOrFail($id);

        $user->delete();

        return back()->with('success', 'User berhasil dinonaktifkan.');
    }

    /* =========================
       RESTORE USER
    ========================== */
    public function restore($id)
    {
        User::withTrashed()
            ->findOrFail($id)
            ->restore();

        return back()->with('success', 'User berhasil diaktifkan kembali.');
    }


    /* =========================
       NONAKTIFKAN PASSWORD
    ========================== */
public function ubahStatus($id)
{
    $user = User::findOrFail($id);

    $user->status = $user->status == 'Aktif'
        ? 'Nonaktif'
        : 'Aktif';

    $user->save();

    return back()->with('success', 'Status user berhasil diperbarui.');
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