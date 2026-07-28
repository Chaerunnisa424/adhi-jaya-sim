<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\Pembelian;
use App\Models\Supplier;

class PembelianController extends Controller
{
    /* =========================
    LIST DATA
    ========================== */
public function index(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        abort(403, 'Unauthorized');
    }

    $role     = $user->role ?? null;
    $idCabang = $user->id_cabang ?? null;

    $limit = $request->get('limit', 10);

    $query = Pembelian::with([
    'supplier',
    'cabang',
    'detail'
]);

    // =========================
    // FILTER ROLE ADMIN
    // =========================
    if ($role === 'Admin') {
        if (!$idCabang) {
            abort(403, 'Cabang tidak ditemukan');
        }
        $query->where('id_cabang', $idCabang);
    }

    // =========================
    // FILTER SUPPLIER
    // =========================
    if ($request->filled('supplier')) {
        $query->where('id_supplier', $request->supplier);
    }

    // =========================
    // FILTER TANGGAL
    // =========================
    if ($request->filled('tanggal')) {
        $query->whereDate('tgl_pembelian', $request->tanggal);
    }

    // =========================
    // FILTER CABANG (SUPERADMIN)
    // =========================
    if ($role === 'Super Admin' && $request->filled('cabang')) {
        $query->where('id_cabang', $request->cabang);
    }

    $pembelian = $query
        ->orderByDesc('created_at')
        ->paginate($limit)
        ->appends($request->query());

    $suppliers = Supplier::orderBy('nama_supplier')->get();

   
    $cabang = DB::table('cabang')->get();

    $view = ($role === 'Super Admin')
    ? 'superadmin.pembelian.index'
    : 'admin.pembelian.index';

    return view($view, compact(
        'pembelian',
        'suppliers',
        'cabang'
    ));
}

    /* =========================
    CREATE FORM
    ========================== */
    public function create(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        abort(403, 'Unauthorized');
    }

    $suppliers = Supplier::orderBy('nama_supplier')->get();
    $produk = collect();

    $kodeTransaksi = $this->generateKodeTransaksi();

    $prefillPO = null;

    if ($request->filled('id_po')) {
        $po = DB::table('purchase_order')
            ->where('id_po', $request->id_po)
            ->where('status', 'Diterima')
            ->first();

        if ($po) {
            $sudahDicatat = DB::table('pembelian')->where('id_po', $po->id_po)->exists();

            // =========================================================
            // GUARD: kalau PO ini SUDAH pernah dicatat, jangan tampilkan
            // form kosong/keisi lagi — redirect balik ke daftar PO dengan
            // pesan yang jelas. Ini mencegah kebingungan kalau admin
            // membuka ulang link lama (WA notif, bookmark, dsb) setelah
            // pembelian sudah tercatat.
            // =========================================================
            if ($sudahDicatat) {

                $routeIndex = $user->role === 'Super Admin'
                    ? 'superadmin.purchase-order.index'
                    : 'admin.purchase-order.index';

                return redirect()
                    ->route($routeIndex)
                    ->with('error', 'PO ' . $po->kode_po . ' sudah pernah dicatat pembeliannya.');
            }

            $detailPO = DB::table('detail_purchase_order as dpo')
                ->join('produk', 'produk.id_produk', '=', 'dpo.id_produk')
                ->select('dpo.*', 'produk.nama_produk', 'produk.kode_produk')
                ->where('dpo.id_po', $po->id_po)
                ->get();

            $prefillPO = [
                'id_po'       => $po->id_po,
                'kode_po'     => $po->kode_po,
                'id_supplier' => $po->id_supplier,
                'id_cabang'   => $po->id_cabang,
                'produk'      => $detailPO,
            ];
        }
    }

    if ($user->role === 'Super Admin') {
        $cabang = DB::table('cabang')->get();

        return view('superadmin.pembelian.create', compact('suppliers', 'cabang', 'produk', 'kodeTransaksi', 'prefillPO'));
    }

    return view('admin.pembelian.create', compact('suppliers', 'produk', 'kodeTransaksi', 'prefillPO'));
}

    /* =========================
    GENERATE KODE TRANSAKSI (PREVIEW)
    ========================== */
    private function generateKodeTransaksi()
    {
        $tanggal = now()->format('ymd');
        $count = Pembelian::whereDate('created_at', now())->count() + 1;

        return 'PB-' . $tanggal . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

/* =========================
   PRODUK BERDASARKAN SUPPLIER
========================== */
public function getProdukBySupplier(int $id_supplier)
{
    $produk = DB::table('produk')
        ->where('id_supplier', $id_supplier)
        ->orderBy('nama_produk')
        ->get();

    return response()->json($produk);
}

    /* =========================
       DETAIL
    ========================== */
    public function show($id)
    {
        try {
            $pembelian = Pembelian::with([
                'supplier',
                'detail.produk',
                'returPembelian' => function ($q) {
                    $q->orderByDesc('id_retur');
                }
            ])
            ->where('id_pembelian', $id)
            ->first();

            if (!$pembelian) {
                return response()->json(['error' => 'Data tidak ditemukan'], 404);
            }

            $response = [
                'kode_transaksi' => $pembelian->kode_transaksi,
                'tgl_pembelian'  => $pembelian->tgl_pembelian,
                'supplier'       => optional($pembelian->supplier)->nama_supplier,
                'total'          => $pembelian->total_bayar,
                'detail'         => [],
                'retur'          => []
            ];

            foreach ($pembelian->detail as $d) {
                $response['detail'][] = [
                    'id_produk'   => $d->id_produk,
                    'kode_produk' => optional($d->produk)->kode_produk,
                    'nama_produk' => optional($d->produk)->nama_produk,
                    'jumlah'      => $d->jumlah,
                    'harga'       => $d->harga_beli,
                    'subtotal'    => $d->subtotal,
                ];
            }
            
            foreach ($pembelian->returPembelian as $r) {

                $response['retur'][] = [
                    'id_retur'      => $r->id_retur,
                    'tanggal_retur' => $r->tanggal_retur,
                    'total_retur'   => $r->total_retur,
                    'status'        => $r->status,
                    'keterangan'    => $r->keterangan,
                ];

            }

            return response()->json($response);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    /* =========================
    STORE
    ========================== */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User tidak login'
            ], 401);
        }

        $validated = $request->validate([
    'tgl_transaksi'        => 'required|date',
    'supplier'              => 'required|exists:supplier,id_supplier',
    'produk'                => 'required|array|min:1',
    'produk.*.kode'         => 'required|string',
    'produk.*.jumlah'       => 'required|integer|min:1',
    'produk.*.harga_beli'   => 'required|numeric|min:0',
    'id_po'                 => 'nullable|exists:purchase_order,id_po',

    'id_cabang' => ($user->role ?? null) == 'Super Admin'
        ? 'required|exists:cabang,id_cabang'
        : 'nullable'
]);

        DB::beginTransaction();

        try {

            $idUser = auth()->id();
            $role = $user->role ?? null;
            $idCabangUser = $user->id_cabang ?? null;

            $idCabang = ($role === 'Super Admin')
                ? ($validated['id_cabang'] ?? null)
                : $idCabangUser;

            if (!$idUser) {
                throw new Exception("User tidak valid");
            }

            if (!$idCabang) {
                throw new Exception("Cabang tidak ditemukan");
            }

            // ===============================
            // GUARD ANTI-DUPLIKAT: id_po sudah pernah dicatat?
            // WAJIB di server — tombol UI yang disembunyikan saja tidak
            // cukup, karena bisa dilewati lewat back button, tab lain,
            // reload dengan URL lama, atau race condition dua request
            // hampir bersamaan.
            //
            // lockForUpdate() mengunci baris purchase_order ini selama
            // transaksi berjalan, jadi kalau ada request kedua untuk
            // id_po yang sama masuk hampir bersamaan, request kedua akan
            // menunggu request pertama commit dulu, baru pengecekan
            // "$sudahAda" di bawah akan mendeteksi duplikatnya dengan
            // benar (tidak ada celah race condition).
            // ===============================
            if (!empty($validated['id_po'])) {

                $poLocked = DB::table('purchase_order')
                    ->where('id_po', $validated['id_po'])
                    ->lockForUpdate()
                    ->first();

                if (!$poLocked || $poLocked->status !== 'Diterima') {
                    throw new Exception("PO ini belum berstatus Diterima, tidak bisa dicatat pembeliannya.");
                }

                $sudahAda = DB::table('pembelian')
                    ->where('id_po', $validated['id_po'])
                    ->exists();

                if ($sudahAda) {
                    throw new Exception("Pembelian untuk PO ini sudah pernah dicatat sebelumnya.");
                }
            }

            // ===============================
            // GENERATE KODE TRANSAKSI FINAL
            // Dikunci (lockForUpdate) supaya aman dari duplikat
            // saat ada input bersamaan dari user lain
            // ===============================
            $tanggal = now()->format('ymd');

            $lastKode = DB::table('pembelian')
                ->whereDate('created_at', now())
                ->lockForUpdate()
                ->orderByDesc('id_pembelian')
                ->value('kode_transaksi');

            $lastNumber = $lastKode ? (int) substr($lastKode, -4) : 0;
            $kodeTransaksi = 'PB-' . $tanggal . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            // hitung total
            $total = collect($validated['produk'])
                ->sum(fn($i) => $i['jumlah'] * $i['harga_beli']);

            // insert header
            $idPembelian = DB::table('pembelian')->insertGetId([
                'kode_transaksi' => $kodeTransaksi,
                'tgl_pembelian'  => $validated['tgl_transaksi'],
                'id_supplier'    => $validated['supplier'],
                'id_po'          => $validated['id_po'] ?? null,
                'id_user'        => $idUser,
                'id_cabang'      => $idCabang,
                'total_bayar'    => $total,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $detail = [];

            foreach ($validated['produk'] as $item) {

                $produk = DB::table('produk')
                    ->where('kode_produk', $item['kode'])
                    ->first();

                if (!$produk) {
                    throw new Exception("Produk tidak ditemukan: " . $item['kode']);
                }

                $subtotal = $item['jumlah'] * $item['harga_beli'];

                $detail[] = [
                    'id_pembelian' => $idPembelian,
                    'id_produk'    => $produk->id_produk,
                    'jumlah'       => $item['jumlah'],
                    'harga_beli'   => $item['harga_beli'],
                    'subtotal'     => $subtotal,
                ];

                // ===============================
                // STOK CABANG
                // ===============================
                $stok = DB::table('stok_cabang')
                    ->where('id_produk', $produk->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->first();

                if ($stok) {
                    DB::table('stok_cabang')
                        ->where('id_stok', $stok->id_stok)
                        ->update([
                            'stok' => $stok->stok + $item['jumlah']
                        ]);
                } else {
                    DB::table('stok_cabang')->insert([
                        'id_produk'    => $produk->id_produk,
                        'id_cabang'    => $idCabang,
                        'stok'         => $item['jumlah'],
                        'stok_minimum' => 0
                    ]);
                }
            }

            DB::table('detail_pembelian')->insert($detail);

            DB::commit();

            return response()->json([
                'status'         => 'success',
                'message'        => 'Berhasil simpan',
                'kode_transaksi' => $kodeTransaksi,
                // Dipakai JS untuk menentukan alur setelah simpan:
                // true  -> transaksi dari PO, redirect ke daftar PO
                //          supaya badge "Sudah Dicatat" langsung terlihat
                // false -> transaksi manual, tetap di halaman & reset form
                'from_po'        => !empty($validated['id_po']),
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }










    /* =========================================================================================
    UPDATE DAN DELETE
    ============================================================================================ */

    


    /* =========================
       EDIT
    ========================== */
    public function edit($id)
    {
        try {
            $pembelian = Pembelian::with('detail.produk')
                ->where('id_pembelian', $id)
                ->first();

            if (!$pembelian) {
                return response()->json(['error' => 'Data tidak ditemukan'], 404);
            }

            $response = [
                'id'             => $pembelian->id_pembelian,
                'kode_transaksi' => $pembelian->kode_transaksi,
                'tgl_pembelian'  => $pembelian->tgl_pembelian,
                'supplier_id'    => $pembelian->id_supplier,
                'detail'         => []
            ];

            foreach ($pembelian->detail as $d) {
                $response['detail'][] = [
                    'kode_produk' => optional($d->produk)->kode_produk,
                    'nama_produk' => optional($d->produk)->nama_produk,
                    'harga'       => $d->harga_beli,
                    'jumlah'      => $d->jumlah,
                ];
            }

            return response()->json($response);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /* =========================
       DELETE
    ========================== */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $pembelian = Pembelian::with('detail')->find($id);

            if (!$pembelian) {
                return response()->json(['status' => 'error'], 404);
            }

            $idCabang = $pembelian->id_cabang;

            // 🔥 rollback stok cabang
            foreach ($pembelian->detail as $d) {
                DB::table('stok_cabang')
                    ->where('id_produk', $d->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->decrement('stok', $d->jumlah);
            }

            $pembelian->detail()->delete();
            $pembelian->delete();

            DB::commit();

            return response()->json(['status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error'], 500);
        }
    }

    /* =========================
       UPDATE
    ========================== */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'tgl_pembelian'        => 'required|date',
                'supplier_id'          => 'required|exists:supplier,id_supplier',
                'produk'               => 'required|array|min:1',
                'produk.*.kode_produk' => 'required|string',
                'produk.*.jumlah'      => 'required|integer|min:1',
                'produk.*.harga_beli'  => 'required|numeric|min:0',
            ]);

            $pembelian = Pembelian::with('detail')->find($id);

            if (!$pembelian) {
                return response()->json(['status' => 'error'], 404);
            }

            $idCabang = $pembelian->id_cabang;

            //rollback stok lama
            foreach ($pembelian->detail as $d) {
                DB::table('stok_cabang')
                    ->where('id_produk', $d->id_produk)
                    ->where('id_cabang', $idCabang)
                    ->decrement('stok', $d->jumlah);
            }

            $pembelian->detail()->delete();

            $total = 0;
            $detailBaru = [];

            foreach ($validated['produk'] as $item) {

                $produk = DB::table('produk')
                    ->where('kode_produk', $item['kode_produk'])
                    ->first();

                if (!$produk) {
                    throw new Exception("Produk tidak ditemukan");
                }

                $subtotal = $item['jumlah'] * $item['harga_beli'];
                $total += $subtotal;

                $detailBaru[] = [
                    'id_pembelian' => $id,
                    'id_produk'    => $produk->id_produk,
                    'jumlah'       => $item['jumlah'],
                    'harga_beli'   => $item['harga_beli'],
                    'subtotal'     => $subtotal,
                ];

                DB::table('stok_cabang')
                    ->updateOrInsert(
                        [
                            'id_produk' => $produk->id_produk,
                            'id_cabang' => $idCabang
                        ],
                        [
                            'stok' => DB::raw('stok + ' . $item['jumlah']),
                            'stok_minimum' => 0
                        ]
                    );
            }

            DB::table('detail_pembelian')->insert($detailBaru);

            $pembelian->update([
                'tgl_pembelian' => $validated['tgl_pembelian'],
                'id_supplier'   => $validated['supplier_id'],
                'total_bayar'   => $total,
            ]);

            DB::commit();

            return response()->json(['status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error'], 500);
        }
    }



}