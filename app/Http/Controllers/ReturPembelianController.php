<?php

namespace App\Http\Controllers;

use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ReturPembelianController extends Controller
{
    /**
     * Halaman utama retur
     */
    public function index(Request $request)
    {
        if (auth()->user()->role == 'Super Admin') {
            return view('superadmin.pembelian.retur');
        }

        return view('admin.pembelian.retur');
    }

    /**
     * Buka halaman retur dari tombol pembelian
     */
    public function create($id)
{
    $pembelian = DB::table('pembelian')
        ->join(
            'supplier',
            'supplier.id_supplier',
            '=',
            'pembelian.id_supplier'
        )
        ->select(
            'pembelian.*',
            'supplier.nama_supplier'
        )
        ->where('pembelian.id_pembelian', $id)
        ->first();

    if (!$pembelian) {
        abort(404);
    }

    // TAMBAHAN: admin cabang hanya boleh buka retur milik pembelian cabangnya sendiri
    if (auth()->user()->role !== 'Super Admin'
        && $pembelian->id_cabang != auth()->user()->id_cabang) {
        abort(403, 'Anda tidak punya akses ke pembelian ini');
    }

    if (auth()->user()->role == 'Super Admin') {
        return view(
            'superadmin.pembelian.retur',
            compact('pembelian')
        );
    }

    return view(
        'admin.pembelian.retur',
        compact('pembelian')
    );
}



    /**
     * Ambil detail pembelian untuk AJAX
     */
 public function getPembelian($id)
{
    $pembelian = DB::table('pembelian')
        ->leftJoin('supplier', 'supplier.id_supplier', '=', 'pembelian.id_supplier')
        ->select(
            'pembelian.*',
            'supplier.nama_supplier'
        )
        ->where('pembelian.id_pembelian', $id)
        ->first();

    if (!$pembelian) {
        return response()->json([
            'status' => 'error',
            'message' => 'Pembelian tidak ditemukan'
        ], 404);
    }

    // TAMBAHAN: admin cabang hanya boleh lihat detail pembelian cabangnya sendiri
    if (auth()->user()->role !== 'Super Admin'
        && $pembelian->id_cabang != auth()->user()->id_cabang) {
        return response()->json([
            'status' => 'error',
            'message' => 'Anda tidak punya akses ke pembelian ini'
        ], 403);
    }

    $detail = DB::table('detail_pembelian')
        ->join('produk', 'produk.id_produk', '=', 'detail_pembelian.id_produk')
        ->select(
            'detail_pembelian.*',
            'produk.kode_produk',
            'produk.nama_produk'
        )
        ->where('detail_pembelian.id_pembelian', $id)
        ->get();

    foreach ($detail as $item) {

        $sudahRetur = DB::table('detail_retur_pembelian')
            ->join(
                'retur_pembelian',
                'retur_pembelian.id_retur',
                '=',
                'detail_retur_pembelian.id_retur'
            )
            ->where(
                'retur_pembelian.id_pembelian',
                $id
            )
            ->where(
                'detail_retur_pembelian.id_produk',
                $item->id_produk
            )
            ->sum('detail_retur_pembelian.jumlah');

        $item->sudah_retur = $sudahRetur;
        $item->maks_retur = $item->jumlah - $sudahRetur;
    }

    return response()->json([
        'status' => 'success',
        'pembelian' => $pembelian,
        'detail' => $detail
    ]);
}

    /**
     * Simpan retur pembelian
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = auth()->user();

            if (!$user) {
                throw new Exception("User tidak login");
            }

            $validated = $request->validate([
                'id_pembelian' => 'required|integer',
                'tanggal_retur' => 'nullable|date',
                'keterangan' => 'nullable|string',
                'produk' => 'required|array|min:1',
                'produk.*.id_produk' => 'required|integer',
                'produk.*.jumlah' => 'required|integer|min:1',
                'produk.*.harga' => 'nullable|numeric',
            ]);

            $tanggalRetur = $validated['tanggal_retur'] ?? now();

            $query = DB::table('pembelian')
                ->where('id_pembelian', $validated['id_pembelian']);

            if ($user->role !== 'Super Admin') {
                $query->where('id_cabang', $user->id_cabang);
            }

            $pembelian = $query->first();

            if (!$pembelian) {
                throw new Exception("Pembelian tidak ditemukan atau tidak punya akses");
            }

            $total = 0;
            $detail = [];

            foreach ($validated['produk'] as $item) {

                $qty = (int) $item['jumlah'];

                if ($qty <= 0) {
                    throw new Exception(
                        "Qty tidak valid untuk produk ID {$item['id_produk']}"
                    );
                }

                $detailBeli = DB::table('detail_pembelian')
                    ->where('id_pembelian', $pembelian->id_pembelian)
                    ->where('id_produk', $item['id_produk'])
                    ->first();

                if (!$detailBeli) {
                    throw new Exception(
                        "Produk ID {$item['id_produk']} tidak ditemukan di pembelian"
                    );
                }

                $sudahReturn = DB::table('detail_retur_pembelian')
                    ->join(
                        'retur_pembelian',
                        'retur_pembelian.id_retur',
                        '=',
                        'detail_retur_pembelian.id_retur'
                    )
                    ->where(
                        'retur_pembelian.id_pembelian',
                        $pembelian->id_pembelian
                    )
                    ->where(
                        'detail_retur_pembelian.id_produk',
                        $item['id_produk']
                    )
                    ->sum('detail_retur_pembelian.jumlah');

                $maxReturn = $detailBeli->jumlah - $sudahReturn;

                if ($qty > $maxReturn) {
                    throw new Exception(
                        "Qty return melebihi batas produk ID {$item['id_produk']}"
                    );
                }

                $harga = $detailBeli->harga_beli;
                $subtotal = $qty * $harga;

                $total += $subtotal;

                $detail[] = [
                    'id_produk' => $item['id_produk'],
                    'jumlah' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];

                $stok = DB::table('stok_cabang')
                    ->where('id_produk', $item['id_produk'])
                    ->where('id_cabang', $pembelian->id_cabang)
                    ->lockForUpdate()
                    ->first();

                if (!$stok) {
                    throw new Exception("Stok produk tidak ditemukan");
                }

                if ($stok->stok < $qty) {
                    throw new Exception("Stok tidak mencukupi untuk retur");
                }

                DB::table('stok_cabang')
                    ->where('id_produk', $item['id_produk'])
                    ->where('id_cabang', $pembelian->id_cabang)
                    ->decrement('stok', $qty);
            }

            $idRetur = DB::table('retur_pembelian')->insertGetId([
                'id_pembelian' => $pembelian->id_pembelian,
                'tanggal_retur' => $tanggalRetur,
                'total_retur' => $total,
                'keterangan' => $validated['keterangan'] ?? null,
                'id_cabang' => $pembelian->id_cabang,
                'id_user' => $user->id_user,
                'status' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($detail as $d) {

                $d['id_retur'] = $idRetur;

                DB::table('detail_retur_pembelian')->insert($d);
            }

            DB::commit();

            // Kirim notifikasi WA ke supplier SETELAH commit sukses,
            // supaya kalau Fonnte gagal/timeout, data retur tetap tersimpan.
            $this->notifikasiSupplierReturBaru($idRetur);

            return response()->json([
                'status' => 'success',
                'message' => 'Retur berhasil dikirim ke supplier, menunggu respon persetujuan'
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: kirim notifikasi WA ke supplier saat ada retur baru
     * yang butuh direspon (setuju/tolak).
     */
    private function notifikasiSupplierReturBaru(int $idRetur): void
    {
        $retur = DB::table('retur_pembelian as r')
            ->join('pembelian as p', 'p.id_pembelian', '=', 'r.id_pembelian')
            ->join('cabang', 'cabang.id_cabang', '=', 'r.id_cabang')
            ->join('supplier', 'supplier.id_supplier', '=', 'p.id_supplier')
            ->select(
                'r.id_retur',
                'r.total_retur',
                'p.kode_transaksi',
                'cabang.nama_cabang',
                'supplier.nama_supplier',
                'supplier.no_telp'
            )
            ->where('r.id_retur', $idRetur)
            ->first();

        if (!$retur) {
            Log::warning('WA Retur Baru tidak dikirim: data retur tidak ditemukan', [
                'id_retur' => $idRetur,
            ]);
            return;
        }

        if (empty($retur->no_telp)) {
            Log::warning('WA Retur Baru tidak dikirim: supplier tidak punya no_telp', [
                'id_retur'      => $idRetur,
                'nama_supplier' => $retur->nama_supplier,
            ]);
            return;
        }

        $totalFormatted = number_format($retur->total_retur, 0, ',', '.');

        $pesan = "Halo *{$retur->nama_supplier}*,\n\n"
            . "Ada pengajuan retur baru untuk transaksi *{$retur->kode_transaksi}* "
            . "dari cabang *{$retur->nama_cabang}* dengan total *Rp{$totalFormatted}*.\n\n"
            . "Mohon segera ditinjau dan direspon (setuju/tolak) melalui link berikut:\n"
            . "https://simtoktan.my.id/supplier/retur-pembelian/{$retur->id_retur}";

        $hasil = FonnteService::kirimPesan($retur->no_telp, $pesan);

        Log::info('Hasil kirim WA Retur Baru: ' . ($hasil ? 'sukses' : 'gagal'), [
            'kode_transaksi' => $retur->kode_transaksi,
            'penerima'       => $retur->nama_supplier,
        ]);
    }

  public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:diganti,ditolak'
    ]);

    DB::beginTransaction();

    try {

        $retur = DB::table('retur_pembelian')
            ->where('id_retur', $id)
            ->first();

        if (!$retur) {
            throw new Exception('Data retur tidak ditemukan');
        }

        // TAMBAHAN: admin cabang hanya boleh update retur cabangnya sendiri
        if (auth()->user()->role !== 'Super Admin'
            && $retur->id_cabang != auth()->user()->id_cabang) {
            throw new Exception('Anda tidak punya akses ke retur ini');
        }

        $statusLama = $retur->status;
        $statusBaru = $request->status;

        /*
        |--------------------------------------------------------------------------
        | Endpoint ini dipakai ADMIN maupun SUPERADMIN untuk tahap terakhir retur:
        | mengonfirmasi barang pengganti fisik sudah sampai (-> diganti),
        | atau membatalkan retur yang sudah disetujui supplier tapi tidak
        | kunjung dikirim (-> ditolak). Admin dibatasi hanya untuk retur
        | di cabangnya sendiri (lihat pengecekan id_cabang di atas).
        |
        | Transisi menunggu -> disetujui/ditolak adalah domain SUPPLIER,
        | lewat SupplierReturController, TIDAK lewat endpoint ini.
        |--------------------------------------------------------------------------
        */
        if ($statusLama !== 'disetujui') {
            throw new Exception(
                "Retur ini belum disetujui supplier (status saat ini: {$statusLama}). " .
                "Tidak bisa dikonfirmasi selesai."
            );
        }
        

            // Stok balik nambah di kedua kasus: baik barang pengganti sampai (diganti),
            // maupun retur dibatalkan setelah sempat disetujui (ditolak) —
            // sama-sama berarti barang cacat yang tadi "ditahan" balik ke stok jual.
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
                    'status' => $statusBaru,
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $statusBaru === 'diganti'
                    ? 'Retur selesai — barang pengganti sudah tercatat masuk ke stok.'
                    : 'Retur dibatalkan, stok dikembalikan.'
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}