<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // =========================
    // DASHBOARD SUPER ADMIN
    // =========================
    public function superadmin()
    {
        // =========================
        // PERIODE
        // =========================

        $now = now();
        $lastMonth = now()->copy()->subMonth();

        // $now = \Carbon\Carbon::create(2026, 6, 1);
        // $lastMonth = $now->copy()->subMonth();

        // =========================
        // TOTAL CARD BULAN INI
        // =========================

        $totalPenjualan = DB::table('penjualan')
            ->whereMonth('tgl_penjualan', $now->month)
            ->whereYear('tgl_penjualan', $now->year)
            ->sum('total_bayar');

        $totalPembelian = DB::table('pembelian')
            ->whereMonth('tgl_pembelian', $now->month)
            ->whereYear('tgl_pembelian', $now->year)
            ->sum('total_bayar');

        $totalPengeluaran = DB::table('pengeluaran')
            ->whereMonth('tgl_pengeluaran', $now->month)
            ->whereYear('tgl_pengeluaran', $now->year)
            ->sum('nominal');

        // =========================
        // LABA KOTOR BULAN INI
        // =========================

        $labaKotor = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->selectRaw('
                SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as laba
            ')
            ->value('laba') ?? 0;

        // =========================
        // LABA BERSIH BULAN INI
        // =========================

        $labaBersih = $labaKotor - $totalPengeluaran;

        // =========================
        // STOK MENIPIS
        // =========================

        $stokMenipis = DB::table('stok_cabang')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        // =========================
        // DATA BULAN LALU
        // =========================

        $penjualanBulanLalu = DB::table('penjualan')
            ->whereMonth('tgl_penjualan', $lastMonth->month)
            ->whereYear('tgl_penjualan', $lastMonth->year)
            ->sum('total_bayar');

        $pembelianBulanLalu = DB::table('pembelian')
            ->whereMonth('tgl_pembelian', $lastMonth->month)
            ->whereYear('tgl_pembelian', $lastMonth->year)
            ->sum('total_bayar');

        $pengeluaranBulanLalu = DB::table('pengeluaran')
            ->whereMonth('tgl_pengeluaran', $lastMonth->month)
            ->whereYear('tgl_pengeluaran', $lastMonth->year)
            ->sum('nominal');

        $labaKotorBulanLalu = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $lastMonth->month)
            ->whereYear('penjualan.tgl_penjualan', $lastMonth->year)
            ->selectRaw('
                SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as laba
            ')
            ->value('laba') ?? 0;

        $labaBersihBulanLalu = $labaKotorBulanLalu - $pengeluaranBulanLalu;

        // =========================
        // GROWTH PENJUALAN
        // =========================

        $growthPenjualan = $penjualanBulanLalu > 0
            ? (($totalPenjualan - $penjualanBulanLalu) / $penjualanBulanLalu) * 100
            : 0;

        // =========================
        // GROWTH PEMBELIAN
        // =========================

        $growthPembelian = $pembelianBulanLalu > 0
            ? (($totalPembelian - $pembelianBulanLalu) / $pembelianBulanLalu) * 100
            : 0;

        // =========================
        // GROWTH LABA
        // =========================

        $growthLaba = $labaBersihBulanLalu != 0
            ? (($labaBersih - $labaBersihBulanLalu) / abs($labaBersihBulanLalu)) * 100
            : 0;

        // =========================
        // PRODUK TERLARIS DAN TERENDAH BULAN INI
        // =========================

        $produkTerlaris = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        $produkTerendah = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('produk.nama_produk')
            ->orderBy('total_terjual', 'asc') // 🔥 penting: ASC
            ->limit(10)
            ->get();

        // =========================
        // KONTRIBUSI LABA LARIS DAN RENDAH BULAN INI
        // =========================

        $kontribusiLaba = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('
                    SUM(
                        (detail_penjualan.harga_jual - produk.harga_beli)
                        * detail_penjualan.jumlah
                    ) as total_laba
                ')
            )
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total_laba')
            ->limit(10)
            ->get();

        $kontribusiLabaTerendah = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as total_laba')
            )
            ->groupBy('produk.nama_produk')
            ->orderBy('total_laba', 'asc') // 🔥 penting
            ->limit(10)
            ->get();

        // =========================
        // RINGKASAN OPERASIONAL
        // =========================

        $totalProduk = DB::table('produk')->count();

        $supplierAktif = DB::table('supplier')
            ->whereNull('deleted_at')
            ->count();

        $jumlahKategori = DB::table('kategori_produk')->count();

        $cabangAktif = DB::table('cabang')
            ->whereNull('deleted_at')
            ->count();

        // =========================
        // INSIGHT BULAN INI
        // =========================

        // --- Ranking kategori penjualan terbanyak (top 5, ada urutannya) ---
        $rankingKategori = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'kategori_produk.nama_kategori',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('kategori_produk.nama_kategori')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // --- Margin keuntungan rata-rata bulan ini (%) ---
        $marginKeuntungan = $totalPenjualan > 0
            ? ($labaKotor / $totalPenjualan) * 100
            : 0;

        // --- Rasio pengeluaran terhadap pendapatan (%) ---
        $rasioPengeluaran = $totalPenjualan > 0
            ? ($totalPengeluaran / $totalPenjualan) * 100
            : 0;

        // Rata-rata nilai transaksi penjualan bulan ini
        $jumlahTransaksi = DB::table('penjualan')
            ->whereMonth('tgl_penjualan', $now->month)
            ->whereYear('tgl_penjualan', $now->year)
            ->count();

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? $totalPenjualan / $jumlahTransaksi
            : 0;

        // Cabang dengan penjualan tertinggi bulan ini (lintas cabang, khusus superadmin)
        $cabangTerlaris = DB::table('penjualan')
            ->join('cabang', 'penjualan.id_cabang', '=', 'cabang.id_cabang')
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'cabang.nama_cabang',
                DB::raw('SUM(penjualan.total_bayar) as total')
            )
            ->groupBy('cabang.nama_cabang')
            ->orderByDesc('total')
            ->first();

        return view('superadmin.dashboard', compact(
            'totalPenjualan',
            'totalPembelian',
            'labaBersih',
            'stokMenipis',
            'growthPenjualan',
            'growthPembelian',
            'growthLaba',
            'produkTerlaris',
            'produkTerendah',
            'kontribusiLaba',
            'kontribusiLabaTerendah',
            'totalProduk',
            'supplierAktif',
            'jumlahKategori',
            'cabangAktif',
            'rankingKategori',
            'marginKeuntungan',
            'rasioPengeluaran',
            'rataRataTransaksi',
            'jumlahTransaksi',
            'cabangTerlaris'
        ));
    }


    // =========================
    // DASHBOARD ADMIN
    // =========================
    public function admin()
    {
        $user = auth()->user();

        $now = now();
        $lastMonth = now()->copy()->subMonth();

        // $now = \Carbon\Carbon::create(2026, 6, 1);
        // $lastMonth = $now->copy()->subMonth();

        // =========================
        // TOTAL CARD BULAN INI
        // =========================

        $totalPenjualan = DB::table('penjualan')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_penjualan', $now->month)
            ->whereYear('tgl_penjualan', $now->year)
            ->sum('total_bayar');

        $totalPembelian = DB::table('pembelian')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_pembelian', $now->month)
            ->whereYear('tgl_pembelian', $now->year)
            ->sum('total_bayar');

        $totalPengeluaran = DB::table('pengeluaran')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_pengeluaran', $now->month)
            ->whereYear('tgl_pengeluaran', $now->year)
            ->sum('nominal');

        // =========================
        // LABA KOTOR BULAN INI
        // =========================

        $labaKotor = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->selectRaw('
                SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as laba
            ')
            ->value('laba') ?? 0;

        // =========================
        // LABA BERSIH BULAN INI
        // =========================

        $labaBersih = $labaKotor - $totalPengeluaran;

        // =========================
        // STOK MENIPIS
        // =========================

        $stokMenipis = DB::table('stok_cabang')
            ->where('id_cabang', $user->id_cabang)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        // =========================
        // DATA BULAN LALU
        // =========================

        $penjualanBulanLalu = DB::table('penjualan')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_penjualan', $lastMonth->month)
            ->whereYear('tgl_penjualan', $lastMonth->year)
            ->sum('total_bayar');

        $pembelianBulanLalu = DB::table('pembelian')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_pembelian', $lastMonth->month)
            ->whereYear('tgl_pembelian', $lastMonth->year)
            ->sum('total_bayar');

        $pengeluaranBulanLalu = DB::table('pengeluaran')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_pengeluaran', $lastMonth->month)
            ->whereYear('tgl_pengeluaran', $lastMonth->year)
            ->sum('nominal');

        $labaKotorBulanLalu = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $lastMonth->month)
            ->whereYear('penjualan.tgl_penjualan', $lastMonth->year)
            ->selectRaw('
                SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as laba
            ')
            ->value('laba') ?? 0;

        $labaBersihBulanLalu = $labaKotorBulanLalu - $pengeluaranBulanLalu;

        // =========================
        // GROWTH PENJUALAN
        // =========================

        $growthPenjualan = $penjualanBulanLalu > 0
            ? (($totalPenjualan - $penjualanBulanLalu) / $penjualanBulanLalu) * 100
            : 0;

        // =========================
        // GROWTH PEMBELIAN
        // =========================

        $growthPembelian = $pembelianBulanLalu > 0
            ? (($totalPembelian - $pembelianBulanLalu) / $pembelianBulanLalu) * 100
            : 0;

        // =========================
        // GROWTH LABA
        // =========================

        $growthLaba = $labaBersihBulanLalu != 0
            ? (($labaBersih - $labaBersihBulanLalu) / abs($labaBersihBulanLalu)) * 100
            : 0;

        // =========================
        // PRODUK TERLARIS BULAN INI
        // =========================

        $produkTerlaris = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        // =========================
        // PRODUK TERENDAH BULAN INI (ADMIN)
        // =========================

        $produkTerendah = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('produk.nama_produk')
            ->orderBy('total_terjual', 'asc')
            ->limit(10)
            ->get();

        // =========================
        // KONTRIBUSI LABA BULAN INI
        // =========================

        $kontribusiLaba = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('
                    SUM(
                        (detail_penjualan.harga_jual - produk.harga_beli)
                        * detail_penjualan.jumlah
                    ) as total_laba
                ')
            )
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total_laba')
            ->limit(10)
            ->get();

        // =========================
        // KONTRIBUSI LABA TERENDAH BULAN INI (ADMIN)
        // =========================

        $kontribusiLabaTerendah = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as total_laba')
            )
            ->groupBy('produk.nama_produk')
            ->orderBy('total_laba', 'asc') // 🔥 penting: TERENDAH
            ->limit(10)
            ->get();

        // =========================
        // RINGKASAN OPERASIONAL
        // =========================
        // Produk, supplier, dan kategori adalah data master global (tidak per-cabang),
        // jadi angkanya sama seperti yang dilihat superadmin.
        // Cabang Aktif tetap ditampilkan sebagai info jumlah cabang aktif di seluruh sistem.

        $totalProduk = DB::table('produk')->count();

        $supplierAktif = DB::table('supplier')
            ->whereNull('deleted_at')
            ->count();

        $jumlahKategori = DB::table('kategori_produk')->count();

        $cabangAktif = DB::table('cabang')
            ->whereNull('deleted_at')
            ->count();

        // =========================
        // INSIGHT BULAN INI (khusus cabang admin ybs)
        // =========================

        // --- Ranking kategori penjualan terbanyak (top 5, per cabang) ---
        $rankingKategori = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->where('penjualan.id_cabang', $user->id_cabang)
            ->whereMonth('penjualan.tgl_penjualan', $now->month)
            ->whereYear('penjualan.tgl_penjualan', $now->year)
            ->select(
                'kategori_produk.nama_kategori',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual')
            )
            ->groupBy('kategori_produk.nama_kategori')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // --- Margin keuntungan rata-rata bulan ini (%) ---
        $marginKeuntungan = $totalPenjualan > 0
            ? ($labaKotor / $totalPenjualan) * 100
            : 0;

        // --- Rasio pengeluaran terhadap pendapatan (%) ---
        $rasioPengeluaran = $totalPenjualan > 0
            ? ($totalPengeluaran / $totalPenjualan) * 100
            : 0;

        $jumlahTransaksi = DB::table('penjualan')
            ->where('id_cabang', $user->id_cabang)
            ->whereMonth('tgl_penjualan', $now->month)
            ->whereYear('tgl_penjualan', $now->year)
            ->count();

        $rataRataTransaksi = $jumlahTransaksi > 0
            ? $totalPenjualan / $jumlahTransaksi
            : 0;

        // Catatan: admin tidak punya "cabangTerlaris" karena dia cuma lihat 1 cabang.

        return view('admin.dashboard', compact(
            'totalPenjualan',
            'totalPembelian',
            'labaBersih',
            'stokMenipis',
            'growthPenjualan',
            'growthPembelian',
            'growthLaba',
            'produkTerlaris',
            'produkTerendah',
            'kontribusiLaba',
            'kontribusiLabaTerendah',
            'totalProduk',
            'supplierAktif',
            'jumlahKategori',
            'cabangAktif',
            'rankingKategori',
            'marginKeuntungan',
            'rasioPengeluaran',
            'rataRataTransaksi',
            'jumlahTransaksi'
        ));
    }


    // =========================
    // DASHBOARD SUPPLIER
    // =========================
    public function supplier()
    {
        $user = auth()->user();
        $idSupplier = $user->id_supplier;

        $now = now();

        // =========================
        // TOTAL CARD PO
        // =========================

        $totalPo = DB::table('purchase_order')
            ->where('id_supplier', $idSupplier)
            ->count();

        $poMenunggu = DB::table('purchase_order')
            ->where('id_supplier', $idSupplier)
            ->where('status', 'Menunggu Konfirmasi')
            ->count();

        $poDiterima = DB::table('purchase_order')
            ->where('id_supplier', $idSupplier)
            ->where('status', 'Diterima')
            ->count();

        $poDitolak = DB::table('purchase_order')
            ->where('id_supplier', $idSupplier)
            ->where('status', 'Ditolak')
            ->count();

        // =========================
        // TOTAL NILAI PO BULAN INI (yang sudah Diterima)
        // =========================

        $totalNilaiPoBulanIni = DB::table('purchase_order')
            ->where('id_supplier', $idSupplier)
            ->where('status', 'Diterima')
            ->whereMonth('tgl_konfirmasi', $now->month)
            ->whereYear('tgl_konfirmasi', $now->year)
            ->sum('total_po');

        // =========================
        // PRODUK PALING SERING DIPESAN (dari PO yang Diterima)
        // =========================

        $produkPalingSeringDipesan = DB::table('detail_purchase_order as dpo')
            ->join('purchase_order as po', 'po.id_po', '=', 'dpo.id_po')
            ->join('produk', 'produk.id_produk', '=', 'dpo.id_produk')
            ->where('po.id_supplier', $idSupplier)
            ->where('po.status', 'Diterima')
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(dpo.jumlah) as total_dipesan')
            )
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total_dipesan')
            ->limit(5)
            ->get();

        // =========================
        // PO TERBARU (5 terakhir, semua status)
        // =========================

        $poTerbaru = DB::table('purchase_order as po')
            ->join('cabang', 'cabang.id_cabang', '=', 'po.id_cabang')
            ->select('po.*', 'cabang.nama_cabang')
            ->where('po.id_supplier', $idSupplier)
            ->orderByDesc('po.created_at')
            ->limit(5)
            ->get();

        return view('supplier.dashboard', compact(
            'totalPo',
            'poMenunggu',
            'poDiterima',
            'poDitolak',
            'totalNilaiPoBulanIni',
            'produkPalingSeringDipesan',
            'poTerbaru'
        ));
    }
}