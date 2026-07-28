<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PROFILE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $user = Auth::user();
        $role = strtolower($user->role);

        /*
        |--------------------------------------------------------------
        | ADMIN = READ ONLY
        |--------------------------------------------------------------
        */
        if ($role === 'admin') {
            return view('admin.profile.index', compact('user'));
        }

        /*
        |--------------------------------------------------------------
        | SUPPLIER = READ ONLY
        |--------------------------------------------------------------
        */
        if ($role === 'supplier') {
            return view('supplier.profile.index', compact('user'));
        }

        /*
        |--------------------------------------------------------------
        | SUPERADMIN
        |--------------------------------------------------------------
        */
        return view('superadmin.profile.index', compact('user'));
    }






    /*
    |--------------------------------------------------------------------------
    | HALAMAN EDIT PROFILE (BERDASARKAN TYPE)
    |--------------------------------------------------------------------------
    */
    public function edit($type)
    {
        // validasi type biar aman
        if (!in_array($type, ['nama', 'username', 'email', 'no_telp', 'password'])) {
            abort(404);
        }

        $user = Auth::user();

        return view('superadmin.profile.edit', compact('type', 'user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE (BERDASARKAN TYPE)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $type)
    {
        $user = Auth::user();

        /*
        |-------------------------
        | UPDATE NAMA
        |-------------------------
        */
        if ($type == 'nama') {

            $request->validate([
                'nama_lengkap' => 'required|max:255',
            ]);

            $user->update([
                'nama_lengkap' => $request->nama_lengkap,
            ]);

            return redirect()
                ->route('superadmin.profile.index')
                ->with('success', 'Nama berhasil diperbarui.');
        }

        /*
        |-------------------------
        | UPDATE USERNAME
        |-------------------------
        */
        if ($type == 'username') {

            $request->validate([
                'username' => 'required|max:255|unique:users,username,' . $user->id_user . ',id_user',
            ]);

            $user->update([
                'username' => $request->username,
            ]);

            return redirect()
                ->route('superadmin.profile.index')
                ->with('success', 'Username berhasil diperbarui.');
        }

        /*
        |-------------------------
        | UPDATE EMAIL
        |-------------------------
        */
        if ($type == 'email') {

            $request->validate([
                'email' => 'required|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            ]);

            $user->update([
                'email' => $request->email,
            ]);

            return redirect()
                ->route('superadmin.profile.index')
                ->with('success', 'Email berhasil diperbarui.');
        }

        /*
        |-------------------------
        | UPDATE NO. TELP (WhatsApp)
        |-------------------------
        */
        if ($type == 'no_telp') {

            $request->validate([
                'no_telp' => 'nullable|string|max:20',
            ]);

            $user->update([
                'no_telp' => $request->no_telp,
            ]);

            return redirect()
                ->route('superadmin.profile.index')
                ->with('success', 'No. Telp berhasil diperbarui.');
        }

        /*
        |-------------------------
        | UPDATE PASSWORD
        |-------------------------
        */
        if ($type == 'password') {

            $request->validate([
                'password_lama' => 'required',
                'password' => 'required|min:6|confirmed',
            ]);

            // cek password lama
            if (!Hash::check($request->password_lama, $user->password)) {

                return back()->withErrors([
                    'password_lama' => 'Password lama tidak sesuai.'
                ]);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route('superadmin.profile.index')
                ->with('success', 'Password berhasil diperbarui.');
        }

        abort(404);
    }
}