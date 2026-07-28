<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::withTrashed()->orderBy('nama_supplier')->get();
        return view('superadmin.supplier.index', compact('supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'nama_pic'      => 'nullable|string|max:100',
            'no_telp'       => 'required|unique:supplier,no_telp',
            'alamat'        => 'required',
            'nama_bank'     => 'nullable|string|max:50',
            'no_rekening'   => 'nullable|string|max:50',
        ], [
            'no_telp.unique' => 'Nomor kontak ini sudah dipakai supplier lain.',
        ]);

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'nama_pic'      => $request->nama_pic,
            'no_telp'       => $request->no_telp,
            'alamat'        => $request->alamat,
            'nama_bank'     => $request->nama_bank,
            'no_rekening'   => $request->no_rekening,
        ]);

        return back()->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return response()->json($supplier);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'nama_pic'      => 'nullable|string|max:100',
            'no_telp'       => 'required|unique:supplier,no_telp,' . $id . ',id_supplier',
            'alamat'        => 'required',
            'nama_bank'     => 'nullable|string|max:50',
            'no_rekening'   => 'nullable|string|max:50',
        ], [
            'no_telp.unique' => 'Nomor kontak ini sudah dipakai supplier lain.',
        ]);

        $supplier = Supplier::findOrFail($id);

        $supplier->update([
            'nama_supplier' => $request->nama_supplier,
            'nama_pic'      => $request->nama_pic,
            'no_telp'       => $request->no_telp,
            'alamat'        => $request->alamat,
            'nama_bank'     => $request->nama_bank,
            'no_rekening'   => $request->no_rekening,
        ]);

        return back()->with('success', 'Supplier berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Supplier::findOrFail($id)->delete();
        return back()->with('success', 'Supplier berhasil dinonaktifkan!');
    }

    public function restore($id)
    {
        Supplier::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Supplier berhasil diaktifkan kembali!');
    }
}