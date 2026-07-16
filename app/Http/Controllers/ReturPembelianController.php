<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

            return response()->json([
                'status' => 'success',
                'message' => 'Retur berhasil disimpan'
            ]);

        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }



   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:menunggu,diganti,refund,ditolak'
    ]);

    DB::beginTransaction();

    try {

        $retur = DB::table('retur_pembelian')
            ->where('id_retur', $id)
            ->first();

        if (!$retur) {
            throw new Exception('Data retur tidak ditemukan');
        }

        $statusLama = $retur->status;
        $statusBaru = $request->status;

        /*
        |--------------------------------------------------------------------------
        | Kembalikan stok jika:
        | menunggu -> diganti
        | menunggu -> ditolak
        |--------------------------------------------------------------------------
        */

        if (
            $statusLama === 'menunggu' &&
            in_array($statusBaru, ['diganti', 'ditolak'])
        ) {

            $detailRetur = DB::table('detail_retur_pembelian')
                ->where('id_retur', $id)
                ->get();

            foreach ($detailRetur as $item) {

                DB::table('stok_cabang')
                    ->where('id_produk', $item->id_produk)
                    ->where('id_cabang', $retur->id_cabang)
                    ->increment('stok', $item->jumlah);
            }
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
            'message' => 'Status retur berhasil diperbarui'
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