<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;

class PenjualanController extends Controller
{
    private function prefix()
    {
        return auth()->user()->role == 'Super Admin' ? 'superadmin' : 'admin';
    }

    private function cabang()
    {
        return auth()->user()->id_cabang;
    }

    // ==========================================================
    // LIST PENJUALAN
    // ==========================================================
    public function index(Request $request)
    {
        $kode = $request->filter_kode;
        $tanggal = $request->filter_tanggal;
        $cabangId = $request->filter_cabang;
        $show = $request->show ?? 10;

        $cabang = Cabang::all();

        $query = Penjualan::with([
            'user',
            'cabang',
            'detailProduk.produk'
        ]);

        if (auth()->user()->role != 'Super Admin') {
            $query->where('id_cabang', auth()->user()->id_cabang);
        }

        $query->when($kode, function ($q) use ($kode) {
            $q->where('kode_transaksi', 'LIKE', "%$kode%");
        });

        $query->when($tanggal, function ($q) use ($tanggal) {
            $q->whereDate('tgl_penjualan', $tanggal);
        });

        $query->when($cabangId, function ($q) use ($cabangId) {
            $q->where('id_cabang', $cabangId);
        });

        $data = $query->orderBy('id_penjualan', 'DESC')
            ->paginate($show)
            ->appends($request->all());

        $prefix = $this->prefix();

    return view($prefix.'.penjualan.index', compact('data', 'cabang', 'prefix'));
    }


    // ==========================================================
    // SHOW DETAIL
    // ==========================================================
   public function show($id)
{
        $query = Penjualan::with([
        'user',
        'cabang',
        'detailProduk.produk'
    ]);

    if (auth()->user()->role != 'Super Admin') {
        $query->where('id_cabang', auth()->user()->id_cabang);
    }

    $penjualan = $query->find($id);

    if (!$penjualan) {
        return response()->json([
            'error' => 'Data tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'kode_transaksi' => $penjualan->kode_transaksi,
        'tgl_penjualan' => $penjualan->tgl_penjualan->format('d M Y H:i'),
        'nama_user'      => $penjualan->user->nama_lengkap ?? '-',
        'nama_cabang'    => $penjualan->cabang->nama_cabang ?? '-',
        'metode_pembayaran' => $penjualan->metode_pembayaran,
        'total_bayar'    => $penjualan->total_bayar,

        'detail' => $penjualan->detailProduk->map(function ($d) {
            return [
                'kode_produk' => $d->produk->kode_produk ?? '-',
                'nama_produk' => $d->produk->nama_produk ?? '-',
                'jumlah'      => $d->jumlah,
                'subtotal'    => $d->subtotal,
            ];
        })->values()
    ]);
}

  

    // ==========================================================
    // CREATE
    // ==========================================================
    public function create()
    {
        $user = auth()->user();

        if ($user->role != 'Super Admin') {

            $produk = DB::table('produk as p')
                ->join('stok_cabang as sc', 'p.id_produk', '=', 'sc.id_produk')
                ->where('sc.id_cabang', $user->id_cabang)
                ->select(
                    'p.id_produk',
                    'p.kode_produk',
                    'p.nama_produk',
                    'p.harga_jual',
                    'p.barcode',
                    'sc.stok',
                    'sc.stok_minimum'
                )
                ->orderBy('p.nama_produk')
                ->get();

        } else {
            $produk = collect();
        }

        $cabang = Cabang::orderBy('nama_cabang')->get();

        $kodeTransaksi = $this->generateKodeTransaksi();

        return view($this->prefix().'.penjualan.create', compact('produk', 'cabang', 'kodeTransaksi'));
    }

    // ==========================================================
    // GENERATE KODE TRANSAKSI (PREVIEW)
    // ==========================================================
    private function generateKodeTransaksi()
    {
        $tanggal = now()->format('ymd');
        $count = Penjualan::whereDate('created_at', now())->count() + 1;

        return 'PJ-' . $tanggal . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }





    // ==========================================================
    // STORE
    // ==========================================================
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            // ================= VALIDASI =================
            if (!$request->metode_pembayaran) {
                throw new \Exception("Metode pembayaran wajib!");
            }

            $detail = json_decode($request->items, true);

            if (!is_array($detail) || count($detail) === 0) {
                throw new \Exception("Produk belum dipilih!");
            }

            // ================= CABANG =================
            $user = auth()->user();

            $idCabang = ($user->role == 'Super Admin')
                ? $request->id_cabang
                : $user->id_cabang;

            if (!$idCabang) {
                throw new \Exception("Cabang tidak valid!");
            }

            // ================= GENERATE KODE TRANSAKSI FINAL =================
            $tanggal = now()->format('ymd');

            $lastKode = Penjualan::whereDate('created_at', now())
                ->lockForUpdate()
                ->orderByDesc('id_penjualan')
                ->value('kode_transaksi');

            $lastNumber = $lastKode ? (int) substr($lastKode, -4) : 0;
            $kodeTransaksi = 'PJ-' . $tanggal . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            // ================= CREATE PENJUALAN =================
            $penjualan = Penjualan::create([
                'kode_transaksi'    => $kodeTransaksi,
                'tgl_penjualan'     => now(),
                'id_user'           => $user->id_user,
                'id_cabang'         => $idCabang,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_bayar'       => (int) $request->total_harga
            ]);

            // ================= LOOP PRODUK =================
            foreach ($detail as $item) {

                if (
                    !isset($item['kode_produk']) ||
                    !isset($item['qty']) ||
                    !isset($item['harga'])
                ) {
                    throw new \Exception("Format item tidak valid!");
                }

                $qty   = (int) $item['qty'];
                $harga = (int) $item['harga'];

                if ($qty <= 0) {
                    throw new \Exception("Qty tidak valid!");
                }

                // ================= AMBIL PRODUK =================
                $produk = Produk::where('kode_produk', $item['kode_produk'])->first();

                if (!$produk) {
                    throw new \Exception("Produk tidak ditemukan: {$item['kode_produk']}");
                }

                // ================= CEK STOK =================
                $stok = DB::table('stok_cabang')
                    ->where('id_produk', $produk->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->lockForUpdate()
                    ->first();

                if (!$stok) {
                    throw new \Exception("Stok tidak ditemukan: {$produk->nama_produk}");
                }

                if ($stok->stok < $qty) {
                    throw new \Exception("Stok {$produk->nama_produk} tidak cukup! Sisa: {$stok->stok}");
                }

                // ================= INSERT DETAIL =================
                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id_penjualan,
                    'id_produk'    => $produk->id_produk,
                    'jumlah'       => $qty,
                    'harga_jual'   => $harga,
                    'subtotal'     => $harga * $qty,
                ]);

                // ================= KURANGI STOK =================
                DB::table('stok_cabang')
                    ->where('id_produk', $produk->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->decrement('stok', $qty);

                // ================= AMBIL STOK BARU =================
                $stokBaru = DB::table('stok_cabang')
                    ->where('id_produk', $produk->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->first();

                // ================= CEK & INSERT NOTIF =================

                if ($stokBaru->stok <= 0) {

                    $exists = DB::table('notifikasi')
                        ->where('id_stok', $stokBaru->id_stok)
                        ->where('pesan', 'LIKE', '%HABIS%')
                        ->where('status', 'unread')
                        ->exists();

                    if (!$exists) {
                        DB::table('notifikasi')->insert([
                            'id_stok'    => $stokBaru->id_stok,
                            'id_cabang'  => $idCabang,
                            'pesan'      => 'STOK HABIS: ' . $produk->nama_produk,
                            'status'     => 'unread',
                            'created_at' => now()
                        ]);
                    }

                } elseif ($stokBaru->stok <= $stokBaru->stok_minimum) {

                    $exists = DB::table('notifikasi')
                        ->where('id_stok', $stokBaru->id_stok)
                        ->where('pesan', 'LIKE', '%MENIPIS%')
                        ->where('status', 'unread')
                        ->exists();

                    if (!$exists) {
                        DB::table('notifikasi')->insert([
                            'id_stok'    => $stokBaru->id_stok,
                            'id_cabang'  => $idCabang,
                            'pesan'      => 'STOK MENIPIS: ' . $produk->nama_produk,
                            'status'     => 'unread',
                            'created_at' => now()
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'         => 'success',
                'kode_transaksi' => $kodeTransaksi,
                'redirect'       => route($this->prefix().'.penjualan.struk', $penjualan->id_penjualan)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    // ==========================================================
    // DELETE
    // ==========================================================
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $detail = DetailPenjualan::where('id_penjualan', $id)->get();

            $penjualan = Penjualan::find($id);

            foreach ($detail as $d) {
                DB::table('stok_cabang')
                    ->where('id_produk', $d->id_produk)
                    ->where('id_cabang', $penjualan->id_cabang) // 🔥 FIX
                    ->increment('stok', $d->jumlah);
            }

            DetailPenjualan::where('id_penjualan', $id)->delete();
            Penjualan::where('id_penjualan', $id)->delete();

            DB::commit();

            return redirect()->route($this->prefix().'.penjualan.index')
                ->with('success', 'Data berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route($this->prefix().'.penjualan.index')
                ->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function getProdukByCabang($id)
    {
        // admin tidak boleh bebas pilih cabang
        if (auth()->user()->role != 'Super Admin') {
            $id = auth()->user()->id_cabang;
        }

        $produk = DB::table('produk as p')
            ->join('stok_cabang as sc', 'p.id_produk', '=', 'sc.id_produk')
            ->where('sc.id_cabang', $id)
            ->select(
                'p.kode_produk',
                'p.nama_produk',
                'p.harga_jual',
                'p.barcode', 
                'sc.stok',
                'sc.stok_minimum'
            )
            ->orderBy('p.nama_produk')
            ->get();

        return response()->json($produk);
    }


    // ==========================================================
    // STRUK
    // ==========================================================

    public function struk($id)
{
    $penjualan = Penjualan::with([
        'user',
        'cabang',
        'detailProduk.produk'
    ])->find($id);

    if (!$penjualan) {
        abort(404, 'Data tidak ditemukan');
    }

    return view($this->prefix().'.penjualan.struk', compact('penjualan'));
}

}