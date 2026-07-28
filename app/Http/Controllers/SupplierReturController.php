<?php

namespace App\Http\Controllers;

use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupplierReturController extends Controller
{
    /**
     * Daftar semua retur yang ditujukan ke supplier yang sedang login.
     */
    public function index()
    {
        $idSupplier = Auth::user()->id_supplier;

        $returList = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->join('cabang', 'cabang.id_cabang', '=', 'r.id_cabang')
            ->select('r.*', 'p.kode_transaksi', 'cabang.nama_cabang')
            ->where('p.id_supplier', $idSupplier)
            ->orderByDesc('r.created_at')
            ->paginate(10);

        return view('supplier.retur-pembelian.index', compact('returList'));
    }

    /**
     * Detail 1 retur beserta daftar produk yang diajukan retur.
     */
    public function show($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $retur = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->join('cabang', 'cabang.id_cabang', '=', 'r.id_cabang')
            ->select('r.*', 'p.kode_transaksi', 'cabang.nama_cabang', 'cabang.alamat as alamat_cabang')
            ->where('r.id_retur', $id)
            ->where('p.id_supplier', $idSupplier) // pastikan retur ini memang milik supplier ini
            ->first();

        if (!$retur) {
            abort(404, 'Retur pembelian tidak ditemukan');
        }

        $detail = DB::table('detail_retur_pembelian as drp')
            ->join('produk', 'produk.id_produk', '=', 'drp.id_produk')
            ->select('drp.*', 'produk.nama_produk', 'produk.kode_produk')
            ->where('drp.id_retur', $id)
            ->get();

        return view('supplier.retur-pembelian.show', compact('retur', 'detail'));
    }

    /**
     * Supplier menyetujui retur — ini baru janji ganti barang,
     * BELUM fisik terkirim, jadi TIDAK boleh ubah stok di sini.
     */
    public function setuju($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $retur = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->select('r.*')
            ->where('r.id_retur', $id)
            ->where('p.id_supplier', $idSupplier)
            ->first();

        if (!$retur) {
            abort(404, 'Retur pembelian tidak ditemukan');
        }

        if ($retur->status !== 'menunggu') {
            return back()->with('error', 'Retur ini sudah diproses sebelumnya.');
        }

        DB::table('retur_pembelian')
            ->where('id_retur', $id)
            ->update([
                'status'     => 'disetujui',
                'updated_at' => now(),
            ]);

        // Kirim notifikasi WA SETELAH update sukses, supaya kalau Fonnte
        // gagal/timeout, status retur tetap tersimpan.
        $this->notifikasiRetur($id, 'disetujui');

        return redirect()
            ->route('supplier.retur-pembelian.index')
            ->with('success', 'Retur berhasil disetujui. Silakan kirim barang pengganti ke cabang tujuan.');
    }

    /**
     * Supplier menolak retur.
     */
    public function tolak($id)
    {
        $idSupplier = Auth::user()->id_supplier;

        $retur = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->select('r.*')
            ->where('r.id_retur', $id)
            ->where('p.id_supplier', $idSupplier)
            ->first();

        if (!$retur) {
            abort(404, 'Retur pembelian tidak ditemukan');
        }

        if ($retur->status !== 'menunggu') {
            return back()->with('error', 'Retur ini sudah diproses sebelumnya.');
        }

        $detailRetur = DB::table('detail_retur_pembelian')
            ->where('id_retur', $id)
            ->get();

        foreach ($detailRetur as $item) {
            DB::table('stok_cabang')
                ->where('id_produk', $item->id_produk)
                ->where('id_cabang', $retur->id_cabang)
                ->increment('stok', $item->jumlah);
        }

        DB::table('retur_pembelian')
            ->where('id_retur', $id)
            ->update([
                'status'     => 'ditolak',
                'updated_at' => now(),
            ]);

        // Kirim notifikasi WA SETELAH update sukses.
        $this->notifikasiRetur($id, 'ditolak');

        return redirect()
            ->route('supplier.retur-pembelian.index')
            ->with('success', 'Retur berhasil ditolak, stok dikembalikan.');
    }

    /**
     * Helper: susun pesan & kirim WA ke Admin cabang terkait
     * DAN ke semua Super Admin, baik saat retur disetujui
     * maupun ditolak oleh supplier.
     */
    private function notifikasiRetur(int $idRetur, string $status): void
    {
        $retur = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->join('cabang', 'cabang.id_cabang', '=', 'r.id_cabang')
            ->join('supplier', 'supplier.id_supplier', '=', 'p.id_supplier')
            ->select(
                'r.id_retur',
                'r.id_cabang',
                'p.kode_transaksi',
                'cabang.nama_cabang',
                'supplier.nama_supplier'
            )
            ->where('r.id_retur', $idRetur)
            ->first();

        if (!$retur) {
            Log::warning('WA Retur tidak dikirim: data retur tidak ditemukan', [
                'id_retur' => $idRetur,
            ]);
            return;
        }

        // Penerima: Admin cabang terkait + semua Super Admin
        $penerima = DB::table('users')
            ->where(function ($q) use ($retur) {
                $q->where(function ($q2) use ($retur) {
                    $q2->where('role', 'Admin')
                       ->where('id_cabang', $retur->id_cabang);
                })
                ->orWhere('role', 'Super Admin');
            })
            ->whereNull('deleted_at')
            ->whereNotNull('no_telp')
            ->get();

        Log::info('Mencoba kirim WA Retur ' . ucfirst($status), [
            'kode_transaksi' => $retur->kode_transaksi,
            'jumlah_penerima' => $penerima->count(),
        ]);

        if ($penerima->isEmpty()) {
            Log::warning('WA Retur tidak dikirim: tidak ada penerima dengan no_telp', [
                'id_retur' => $idRetur,
            ]);
            return;
        }

        if ($status === 'disetujui') {
            $isiPesan = "Retur untuk transaksi *{$retur->kode_transaksi}* (cabang *{$retur->nama_cabang}*) "
                . "telah *DISETUJUI* oleh *{$retur->nama_supplier}*.\n\n"
                . "Barang pengganti akan segera dikirim ke cabang tujuan. Mohon segera dicatat saat barang sudah diterima.\n"
                . "https://simtoktan.my.id/superadmin/pembelian";
        } else {
            $isiPesan = "Retur untuk transaksi *{$retur->kode_transaksi}* (cabang *{$retur->nama_cabang}*) "
                . "telah *DITOLAK* oleh *{$retur->nama_supplier}*.\n\n"
                . "Stok terkait sudah dikembalikan ke cabang. Silakan cek detail melalui link berikut:\n"
                . "https://simtoktan.my.id/superadmin/pembelian";
        }

        foreach ($penerima as $user) {

            // Sapaan dipersonalisasi sesuai penerima:
            // - Admin cabang disapa dengan nama cabangnya
            // - Super Admin disapa dengan nama lengkapnya sendiri
            if ($user->role === 'Admin') {
                $sapaan = "Halo Admin *{$retur->nama_cabang}*,\n\n";
            } else {
                $sapaan = "Halo *{$user->nama_lengkap}*,\n\n";
            }

            $pesan = $sapaan . $isiPesan;

            $hasil = FonnteService::kirimPesan($user->no_telp, $pesan);

            Log::info('Hasil kirim WA Retur ' . ucfirst($status) . ': ' . ($hasil ? 'sukses' : 'gagal'), [
                'kode_transaksi' => $retur->kode_transaksi,
                'penerima'       => $user->nama_lengkap,
                'role'           => $user->role,
            ]);
        }
    }
}