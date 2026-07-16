<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class CabangController extends Controller
{

public function index()
    {
        $cabang = Cabang::withTrashed()->get();
        return view('superadmin.cabang.index', compact('cabang'));
    }

        public function restore($id)
    {
        Cabang::withTrashed()
            ->findOrFail($id)
            ->restore();

        return back()->with('success', 'Cabang berhasil diaktifkan kembali');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_cabang' => 'required|max:100',
            'alamat' => 'nullable',
            'no_telp' => 'nullable|max:20'
        ]);

        Cabang::create([
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp
        ]);

        return back()->with('success', 'Data cabang berhasil ditambahkan');
    }

    public function update(Request $request, $id) 
    {
        $request->validate([
            'nama_cabang' => 'required|max:100',
            'alamat' => 'nullable',
            'no_telp' => 'nullable|max:20'
        ]);

        $cabang = Cabang::findOrFail($id);

        $cabang->update([
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp
        ]);

        return back()->with('success', 'Data cabang berhasil diupdate');
    }

    public function destroy($id)
    {
        Cabang::findOrFail($id)->delete();
        return back()->with('success', 'Data cabang berhasil dihapus');
    }


    public function stok($id)
    {
        $cabang = Cabang::findOrFail($id);

        $stok = DB::table('stok_cabang')
            ->join('produk', 'stok_cabang.id_produk', '=', 'produk.id_produk')
            ->where('stok_cabang.id_cabang', $id)
            ->select(
                'stok_cabang.id_stok',
                'produk.nama_produk',
                'stok_cabang.stok',
                'stok_cabang.stok_minimum'
            )
            ->get();

        return view('superadmin.cabang.stok', compact('cabang', 'stok'));
    }

    public function updateMinimum(Request $request, $id)
    {
        $request->validate([
            'stok_minimum' => 'required|integer|min:0'
        ]);

        DB::table('stok_cabang')
            ->where('id_stok', $id)
            ->update([
                'stok_minimum' => $request->stok_minimum
            ]);

        return back()->with('success', 'Stok minimum berhasil diupdate');
    }


    public function stokSaya()
{
    $user = auth()->user();

    $cabang = Cabang::findOrFail($user->id_cabang);

    $stok = DB::table('stok_cabang')
        ->join('produk', 'stok_cabang.id_produk', '=', 'produk.id_produk')
        ->where('stok_cabang.id_cabang', $user->id_cabang)
        ->select(
            'stok_cabang.id_stok',
            'produk.nama_produk',
            'stok_cabang.stok',
            'stok_cabang.stok_minimum'
        )
        ->get();

    return view('admin.stok', compact('cabang', 'stok'));
}
}