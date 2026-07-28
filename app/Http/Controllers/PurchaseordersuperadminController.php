<?php

namespace App\Http\Controllers;

use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PurchaseOrderSuperadminController extends Controller
{
    /**
     * Daftar semua PO yang pernah dikirim superadmin ke supplier manapun.
     */
    public function index(Request $request)
    {
        $query = DB::table('purchase_order as po')
        ->join('supplier', 'supplier.id_supplier', '=', 'po.id_supplier')
        ->join('cabang', 'cabang.id_cabang', '=', 'po.id_cabang')
        ->select('po.*', 'supplier.nama_supplier', 'cabang.nama_cabang')
        ->selectSub(function ($sub) {
            $sub->from('pembelian')
                ->selectRaw('COUNT(*)')
                ->whereColumn('pembelian.id_po', 'po.id_po');
        }, 'jumlah_pembelian');

        if ($request->filled('cari')) {
            $query->where('po.kode_po', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('supplier')) {
            $query->where('po.id_supplier', $request->supplier);
        }

        if ($request->filled('cabang')) {
            $query->where('po.id_cabang', $request->cabang);
        }

        if ($request->filled('status')) {
            $query->where('po.status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('po.tgl_po', $request->tanggal);
        }

        $limit = $request->input('limit', 10);
        $poList = $query->orderByDesc('po.created_at')->paginate($limit);

        $suppliers = DB::table('supplier')->whereNull('deleted_at')->orderBy('nama_supplier')->get();
        $cabangList = DB::table('cabang')->whereNull('deleted_at')->orderBy('nama_cabang')->get();

        return view('superadmin.purchase-order.index', compact('poList', 'suppliers', 'cabangList'));
    }

    /**
     * Form bikin PO baru.
     */
    public function create()
    {
        $suppliers = DB::table('supplier')->whereNull('deleted_at')->orderBy('nama_supplier')->get();
        $cabangList = DB::table('cabang')->whereNull('deleted_at')->orderBy('nama_cabang')->get();

        return view('superadmin.purchase-order.create', compact('suppliers', 'cabangList'));
    }

    /**
     * Ambil daftar produk milik 1 supplier (dipakai AJAX di form create).
     * Mengembalikan produk beserta harga_beli terakhir sebagai default.
     */
    public function getProdukBySupplier($id_supplier)
    {
        $produk = DB::table('produk')
            ->where('id_supplier', $id_supplier)
            ->select('id_produk', 'kode_produk', 'nama_produk', 'harga_beli')
            ->orderBy('nama_produk')
            ->get();

        return response()->json($produk);
    }

    /**
     * Simpan PO baru -> status default 'Menunggu Konfirmasi',
     * lalu kirim notifikasi WhatsApp ke supplier via Fonnte.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_supplier'        => 'required|exists:supplier,id_supplier',
            'id_cabang'          => 'required|exists:cabang,id_cabang',
            'tgl_po'             => 'required|date',
            'catatan'            => 'nullable|string',
            'produk'             => 'required|array|min:1',
            'produk.*.id_produk' => 'required|exists:produk,id_produk',
            'produk.*.jumlah'    => 'required|integer|min:1',
            'produk.*.harga'     => 'required|numeric|min:0',
        ]);

        $kodePo  = 'PO' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        $totalPo = collect($request->produk)->sum(fn ($item) => $item['jumlah'] * $item['harga']);

        DB::beginTransaction();

        try {
            $idPo = DB::table('purchase_order')->insertGetId([
                'kode_po'     => $kodePo,
                'tgl_po'      => $request->tgl_po,
                'id_supplier' => $request->id_supplier,
                'id_cabang'   => $request->id_cabang,
                'id_user'     => Auth::id(),
                'status'      => 'Menunggu Konfirmasi',
                'catatan'     => $request->catatan,
                'total_po'    => $totalPo,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            $rows = collect($request->produk)->map(fn ($item) => [
                'id_po'      => $idPo,
                'id_produk'  => $item['id_produk'],
                'jumlah'     => $item['jumlah'],
                'harga_beli' => $item['harga'],
                'subtotal'   => $item['jumlah'] * $item['harga'],
            ])->all();

            DB::table('detail_purchase_order')->insert($rows);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat PO: ' . $e->getMessage());
        }

        // Kirim notifikasi WA SETELAH transaksi sukses, supaya kalau Fonnte
        // gagal/timeout, PO tetap tersimpan (tidak ikut rollback).
        $this->notifikasiSupplier($idPo, $request->id_supplier, $request->id_cabang, $kodePo, $totalPo);

        return redirect()
            ->route('superadmin.purchase-order.index')
            ->with('success', "PO $kodePo berhasil dibuat dan dikirim ke supplier.");
    }

    /**
     * Detail 1 PO (read-only, buat superadmin pantau status).
     */
    public function show($id)
    {
        $po = DB::table('purchase_order as po')
            ->join('supplier', 'supplier.id_supplier', '=', 'po.id_supplier')
            ->join('cabang', 'cabang.id_cabang', '=', 'po.id_cabang')
            ->select('po.*', 'supplier.nama_supplier', 'cabang.nama_cabang', 'cabang.alamat as alamat_cabang')
            ->where('po.id_po', $id)
            ->first();

        if (!$po) {
            abort(404, 'Purchase Order tidak ditemukan');
        }

            $detail = DB::table('detail_purchase_order as dpo')
            ->join('produk', 'produk.id_produk', '=', 'dpo.id_produk')
            ->select('dpo.*', 'produk.nama_produk', 'produk.kode_produk')
            ->where('dpo.id_po', $id)
            ->get();

        $sudahDicatat = DB::table('pembelian')->where('id_po', $id)->exists();

        return view('superadmin.purchase-order.show', compact('po', 'detail', 'sudahDicatat'));
    }

    /**
     * Helper: susun pesan & kirim WA ke supplier lewat Fonnte.
     */
    private function notifikasiSupplier(int $idPo, int $idSupplier, int $idCabang, string $kodePo, float $totalPo): void
        {
            $supplier = DB::table('supplier')->where('id_supplier', $idSupplier)->first();
            $cabang   = DB::table('cabang')->where('id_cabang', $idCabang)->first();

            Log::info('Mencoba kirim WA PO', [
                'kode_po'  => $kodePo,
                'supplier' => $supplier->nama_supplier ?? null,
                'no_telp'  => $supplier->no_telp ?? null,
            ]);

            if (!$supplier || empty($supplier->no_telp)) {
                Log::warning('WA PO tidak dikirim: supplier tidak ditemukan atau no_telp kosong', [
                    'id_supplier' => $idSupplier,
                ]);
                return;
            }

            $pesan = "Halo *{$supplier->nama_supplier}*,\n\n"
                . "Ada Purchase Order baru dari *Adhi Jaya Tani*:\n"
                . "Kode PO: *{$kodePo}*\n"
                . "Cabang Tujuan: {$cabang->nama_cabang}\n"
                . "Total: Rp " . number_format($totalPo, 0, ',', '.') . "\n\n"
                . "Silakan cek dan konfirmasi PO ini melalui link berikut:\n"
                . "https://simtoktan.my.id/supplier/purchase-order/{$idPo}";

            $hasil = FonnteService::kirimPesan($supplier->no_telp, $pesan);

            Log::info('Hasil kirim WA PO: ' . ($hasil ? 'sukses' : 'gagal'), ['kode_po' => $kodePo]);
        }
}