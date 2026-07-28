<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cabang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $data = User::withTrashed()
            ->with(['cabang', 'supplierData'])
            ->where('role', '!=', 'Super Admin')
            ->get();

        $cabang   = Cabang::whereNull('deleted_at')->get();
        $supplier = Supplier::whereNull('deleted_at')->get();

        return view('superadmin.user.index', compact('data', 'cabang', 'supplier'));
    }

    private function normalizeNoTelp($input)
    {
        if (empty($input)) {
            return null;
        }

        $angka = preg_replace('/\D/', '', $input);

        if (str_starts_with($angka, '62')) {
            $angka = substr($angka, 2);
        } elseif (str_starts_with($angka, '0')) {
            $angka = substr($angka, 1);
        }

        return '+62' . $angka;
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
            'no_telp'      => 'nullable|string|max:20',
            'password'     => 'required',
            'role'         => 'required|in:Admin,Supplier',
            'id_cabang'    => 'required_if:role,Admin|nullable|integer',
            'id_supplier'  => 'required_if:role,Supplier|nullable|integer',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'no_telp' => $this->normalizeNoTelp($request->no_telp),
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'id_cabang'    => $request->role == 'Admin' ? $request->id_cabang : null,
            'id_supplier'  => $request->role == 'Supplier' ? $request->id_supplier : null,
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
            'no_telp'      => 'nullable|string|max:20',
            'role'         => 'required|in:Admin,Supplier',
            'id_cabang'    => 'required_if:role,Admin|nullable|integer',
            'id_supplier'  => 'required_if:role,Supplier|nullable|integer',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'no_telp' => $this->normalizeNoTelp($request->no_telp),
            'role'         => $request->role,
            'id_cabang'    => $request->role == 'Admin' ? $request->id_cabang : null,
            'id_supplier'  => $request->role == 'Supplier' ? $request->id_supplier : null,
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
       UBAH STATUS (Aktif/Nonaktif)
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