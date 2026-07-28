<?php

namespace App\Http\Controllers;

use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    /**
     * Daftar semua PO yang ditujukan ke supplier yang sedang login.
     */
public function index(Request $request)
{
    $idSupplier = Auth::user()->id_supplier;

    $query = DB::table('purchase_order as po')
        ->join('cabang', 'cabang.id_cabang', '=', 'po.id_cabang')
        ->select('po.*', 'cabang.nama_cabang')
        ->where('po.id_supplier', $idSupplier);

    // Cari: Kode PO atau Nama Cabang
    if ($request->filled('cari')) {
        $cari = $request->cari;
        $query->where(function ($q) use ($cari) {
            $q->where('po.kode_po', 'like', "%{$cari}%")
              ->orWhere('cabang.nama_cabang', 'like', "%{$cari}%");
        });
    }

    // Status
    if ($request->filled('status')) {
        $query->where('po.status', $request->status);
    }

    // Rentang tanggal
    if ($request->filled('tanggal_awal')) {
        $query->whereDate('po.tgl_po', '>=', $request->tanggal_awal);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('po.tgl_po', '<=', $request->tanggal_akhir);
    }

    $limit = $request->input('limit', 10);

    $poList = $query->orderByDesc('po.created_at')->paginate($limit);

    return view('supplier.purchase-order.index', compact('poList'));
}



    /**
     * Detail 1 PO beserta daftar produk yang dipesan.
     */
    public function show($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $po = DB::table('purchase_order as po')
            ->join('cabang', 'cabang.id_cabang', '=', 'po.id_cabang')
            ->select('po.*', 'cabang.nama_cabang', 'cabang.alamat as alamat_cabang')
            ->where('po.id_po', $id)
            ->where('po.id_supplier', $idSupplier)
            ->first();

        if (!$po) {
            abort(404, 'Purchase Order tidak ditemukan');
        }

        $detail = DB::table('detail_purchase_order as dpo')
            ->join('produk', 'produk.id_produk', '=', 'dpo.id_produk')
            ->select('dpo.*', 'produk.nama_produk', 'produk.kode_produk')
            ->where('dpo.id_po', $id)
            ->get();

        return view('supplier.purchase-order.show', compact('po', 'detail'));
    }

    /**
     * Supplier menerima PO.
     * Hanya update status -> tidak lagi otomatis mengisi
     * pembelian/stok (trigger MySQL sudah dihapus).
     * Pencatatan pembelian dilakukan manual oleh Admin
     * setelah barang fisik diterima.
     */
    public function terima($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $po = DB::table('purchase_order')
            ->where('id_po', $id)
            ->where('id_supplier', $idSupplier)
            ->first();

        if (!$po) {
            abort(404, 'Purchase Order tidak ditemukan');
        }

        if ($po->status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'PO ini sudah diproses sebelumnya.');
        }

        DB::table('purchase_order')
            ->where('id_po', $id)
            ->update([
                'status'         => 'Diterima',
                'tgl_konfirmasi' => now(),
                'updated_at'     => now(),
            ]);

        // Kirim notifikasi WA SETELAH update sukses, supaya kalau Fonnte
        // gagal/timeout, status PO tetap tersimpan.
        $this->notifikasiAdminCabang($po);

        return redirect()
            ->route('supplier.purchase-order.index')
            ->with('success', 'PO berhasil diterima. Admin cabang tujuan sudah diberi tahu.');
    }

    /**
     * Supplier menolak PO.
     */
    public function tolak($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $po = DB::table('purchase_order')
            ->where('id_po', $id)
            ->where('id_supplier', $idSupplier)
            ->first();

        if (!$po) {
            abort(404, 'Purchase Order tidak ditemukan');
        }

        if ($po->status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'PO ini sudah diproses sebelumnya.');
        }

        DB::table('purchase_order')
            ->where('id_po', $id)
            ->update([
                'status'         => 'Ditolak',
                'tgl_konfirmasi' => now(),
                'updated_at'     => now(),
            ]);

        $this->notifikasiPenolakan($po);

        return redirect()
            ->route('supplier.purchase-order.index')
            ->with('success', 'PO berhasil ditolak.');
    }

    /**
     * Helper: susun pesan & kirim WA ke Admin cabang tujuan
     * saat PO dikonfirmasi supplier.
     */
    private function notifikasiAdminCabang($po): void
    {
        $supplier = DB::table('supplier')->where('id_supplier', $po->id_supplier)->first();
        $cabang   = DB::table('cabang')->where('id_cabang', $po->id_cabang)->first();

        $adminList = DB::table('users')
            ->where('id_cabang', $po->id_cabang)
            ->where('role', 'Admin')
            ->whereNull('deleted_at')
            ->whereNotNull('no_telp')
            ->get();

        Log::info('Mencoba kirim WA PO Diterima', [
            'kode_po'      => $po->kode_po,
            'jumlah_admin' => $adminList->count(),
        ]);

        if ($adminList->isEmpty()) {
            Log::warning('WA PO Diterima tidak dikirim: tidak ada Admin dengan no_telp untuk cabang ini', [
                'id_cabang' => $po->id_cabang,
            ]);
            return;
        }

        $pesan = "Halo Admin *{$cabang->nama_cabang}*,\n\n"
        . "PO *{$po->kode_po}* telah *DIKONFIRMASI* oleh *{$supplier->nama_supplier}*.\n"
        . "Total: Rp " . number_format($po->total_po, 0, ',', '.') . "\n\n"
        . "Barang akan segera dikirim. Setelah barang sampai, mohon segera catat "
        . "pembelian melalui link berikut:\n"
        . "https://simtoktan.my.id/superadmin/purchase-order/{$po->id_po}";

        foreach ($adminList as $admin) {
            $hasil = FonnteService::kirimPesan($admin->no_telp, $pesan);

            Log::info('Hasil kirim WA PO Diterima: ' . ($hasil ? 'sukses' : 'gagal'), [
                'kode_po' => $po->kode_po,
                'admin'   => $admin->nama_lengkap,
            ]);
        }
    }

    /**
     * Helper: susun pesan & kirim WA ke pembuat PO (SuperAdmin)
     * saat PO ditolak supplier.
     */
    private function notifikasiPenolakan($po): void
    {
        $supplier = DB::table('supplier')->where('id_supplier', $po->id_supplier)->first();

        $pembuat = DB::table('users')
            ->where('id_user', $po->id_user)
            ->whereNotNull('no_telp')
            ->first();

        Log::info('Mencoba kirim WA PO Ditolak', [
            'kode_po' => $po->kode_po,
            'ada_no_telp_pembuat' => (bool) $pembuat,
        ]);

        if (!$pembuat) {
            Log::warning('WA PO Ditolak tidak dikirim: pembuat PO tidak ditemukan atau no_telp kosong', [
                'id_user' => $po->id_user,
            ]);
            return;
        }

      $pesan = "Halo *{$pembuat->nama_lengkap}*,\n\n"
        . "PO *{$po->kode_po}* *DITOLAK* oleh *{$supplier->nama_supplier}*.\n\n"
        . "Silakan cek kembali melalui link berikut, atau buat PO baru jika diperlukan:\n"
        . "https://simtoktan.my.id/superadmin/purchase-order/{$po->id_po}";
        
        $hasil = FonnteService::kirimPesan($pembuat->no_telp, $pesan);

        Log::info('Hasil kirim WA PO Ditolak: ' . ($hasil ? 'sukses' : 'gagal'), ['kode_po' => $po->kode_po]);
    }
}