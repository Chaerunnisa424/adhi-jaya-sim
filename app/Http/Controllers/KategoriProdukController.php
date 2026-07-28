<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriProduk;

class KategoriProdukController extends Controller
{
    // Tampilkan halaman index + tabel kategori
    public function index()
    {
        $kategoriproduk = KategoriProduk::orderBy('nama_kategori', 'asc')->get();
        return view('superadmin.kategoriproduk.index', compact('kategoriproduk'));
    }

    // Simpan data kategori baru dari modal
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100',
            'kode_prefix'   => 'required|max:10|unique:kategori_produk,kode_prefix',
        ], [
            'kode_prefix.unique' => 'Kode prefix sudah dipakai kategori lain.',
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori,
            'kode_prefix'   => strtoupper($request->kode_prefix),
        ]);

        return redirect()->route('superadmin.kategoriproduk.index')
                         ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Update kategori dari modal edit
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori_produk,nama_kategori,' . $id . ',id_kategori',
            'kode_prefix'   => 'required|max:10|unique:kategori_produk,kode_prefix,' . $id . ',id_kategori',
        ], [
            'kode_prefix.unique' => 'Kode prefix sudah dipakai kategori lain.',
        ]);

        $kategori = KategoriProduk::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'kode_prefix'   => strtoupper($request->kode_prefix),
        ]);

        return redirect()->route('superadmin.kategoriproduk.index')
                        ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Hapus kategori
    public function destroy($id)
    {
        $kategori = KategoriProduk::findOrFail($id);
        $kategori->delete();

        return redirect()->route('superadmin.kategoriproduk.index')
                         ->with('success', 'Kategori berhasil dihapus!');
    }
}