<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use App\Models\Cabang;

class PengeluaranController extends Controller
{
    // PREFIX DINAMIS
    private function prefix()
    {
        return auth()->user()->role === 'Super Admin'
            ? 'superadmin'
            : 'admin';
    }

    // ==========================================================
    // INDEX
    // ==========================================================
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Pengeluaran::with(['user', 'cabang'])
            ->orderBy('id_pengeluaran', 'DESC');

        // FILTER TANGGAL
        if ($request->tgl) {
            $query->whereDate('tgl_pengeluaran', $request->tgl);
        }

        // ADMIN hanya lihat cabangnya sendiri
        if ($user->role !== 'Super Admin') {
            $query->where('id_cabang', $user->id_cabang);
        }

        // SUPER ADMIN bisa filter cabang
        if ($user->role === 'Super Admin' && $request->cabang) {
            $query->where('id_cabang', $request->cabang);
        }

        $pengeluaran = $query->paginate(10);
        $cabang = Cabang::all();

        return view($this->prefix() . '.pengeluaran.index', compact('pengeluaran', 'cabang'));
    }

    // ==========================================================
    // CREATE
    // ==========================================================
    public function create()
    {
        $user = auth()->user();

        $cabang = ($user->role === 'Super Admin')
            ? Cabang::all()
            : Cabang::where('id_cabang', $user->id_cabang)->get();

        return view($this->prefix() . '.pengeluaran.create', compact('cabang'));
    }

    // ==========================================================
    // STORE
    // ==========================================================
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'tgl_pengeluaran' => 'required',
            'kategori' => 'required|in:operasional,gaji,listrik,pembelian,atk,uang_makan,transport,lainnya',
            'keterangan' => 'required',
            'nominal' => 'required|numeric',
        ]);

        // DEFAULT CABANG ADMIN
        $idCabang = $user->id_cabang;

        // SUPER ADMIN pilih cabang
        if ($user->role === 'Super Admin') {
            $request->validate([
                'id_cabang' => 'required|exists:cabang,id_cabang'
            ]);

            $idCabang = $request->id_cabang;
        }

        Pengeluaran::create([
            'tgl_pengeluaran' => now()->toDateString(),
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
            'nominal' => $request->nominal,
            'id_user' => $user->id_user,
            'id_cabang' => $idCabang,
        ]);

        return redirect()
            ->route($this->prefix() . '.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan');
    }

    // ==========================================================
    // EDIT
    // ==========================================================
    public function edit($id_pengeluaran)
    {
        $user = auth()->user();

        $query = Pengeluaran::where('id_pengeluaran', $id_pengeluaran);

        // ADMIN tidak boleh akses cabang lain
        if ($user->role !== 'Super Admin') {
            $query->where('id_cabang', $user->id_cabang);
        }

        $pengeluaran = $query->firstOrFail();

        return view($this->prefix() . '.pengeluaran.edit', compact('pengeluaran'));
    }

    // ==========================================================
    // UPDATE
    // ==========================================================
    public function update(Request $request, $id_pengeluaran)
    {
        $user = auth()->user();

        $request->validate([
            'tgl_pengeluaran' => 'required',
            'kategori' => 'required|in:operasional,gaji,listrik,pembelian,atk,uang_makan,transport,lainnya',
            'keterangan' => 'required',
            'nominal' => 'required|numeric',
        ]);

        $query = Pengeluaran::where('id_pengeluaran', $id_pengeluaran);

        // ADMIN hanya bisa update cabangnya sendiri
        if ($user->role !== 'Super Admin') {
            $query->where('id_cabang', $user->id_cabang);
        }

        $pengeluaran = $query->firstOrFail();

        $pengeluaran->update([
            'tgl_pengeluaran' => $request->tgl_pengeluaran,
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
            'nominal' => $request->nominal,
        ]);

        return redirect()
            ->route($this->prefix() . '.pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diupdate');
    }

    // ==========================================================
    // DELETE
    // ==========================================================
    public function destroy($id)
    {
        $user = auth()->user();

        $query = Pengeluaran::where('id_pengeluaran', $id);

        if ($user->role !== 'Super Admin') {
            $query->where('id_cabang', $user->id_cabang);
        }

        $pengeluaran = $query->firstOrFail();
        $pengeluaran->delete();

        return redirect()
            ->route($this->prefix() . '.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus');
    }
}