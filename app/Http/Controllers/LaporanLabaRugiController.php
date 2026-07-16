<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanLabaRugiExport;

class LaporanLabaRugiController extends Controller
{
    public function index(Request $request)
    {
        // ======================================================
        // FILTER
        // ======================================================

        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $cabangId     = $request->id_cabang;

        // ======================================================
        // DATA CABANG
        // ======================================================

        $cabang = Cabang::orderBy('nama_cabang')->get();

        // ======================================================
        // QUERY DASAR
        // ======================================================

        $penjualanQuery   = DB::table('penjualan');
        $pembelianQuery   = DB::table('pembelian');
        $pengeluaranQuery = DB::table('pengeluaran');

        $this->applyFilterTanggal($penjualanQuery, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');
        $this->applyFilterTanggal($pembelianQuery, $tanggalAwal, $tanggalAkhir, 'tgl_pembelian');
        $this->applyFilterTanggal($pengeluaranQuery, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

        if ($cabangId) {
            $penjualanQuery->where('id_cabang', $cabangId);
            $pembelianQuery->where('id_cabang', $cabangId);
            $pengeluaranQuery->where('id_cabang', $cabangId);
        }

        // ======================================================
        // TOTAL CARD
        // ======================================================

        $totalPenjualan   = (clone $penjualanQuery)->sum('total_bayar');
        $totalPembelian   = (clone $pembelianQuery)->sum('total_bayar');
        $totalPengeluaran = (clone $pengeluaranQuery)->sum('nominal');

        // ======================================================
        // LABA KOTOR
        // ======================================================

        $labaKotorQuery = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk');

        $this->applyFilterTanggal($labaKotorQuery, $tanggalAwal, $tanggalAkhir, 'penjualan.tgl_penjualan');

        if ($cabangId) {
            $labaKotorQuery->where('penjualan.id_cabang', $cabangId);
        }

        $labaKotor = $labaKotorQuery
            ->selectRaw('
                SUM(
                    (detail_penjualan.harga_jual - produk.harga_beli)
                    * detail_penjualan.jumlah
                ) as laba
            ')
            ->value('laba');

        $labaKotor = $labaKotor ?? 0;

        // ======================================================
        // LABA BERSIH
        // ======================================================

        $labaBersih = $labaKotor - $totalPengeluaran;

        // ======================================================
        // KATEGORI TERBESAR
        // ======================================================

        $kategoriTerbesar = DB::table('pengeluaran')
            ->select('kategori', DB::raw('SUM(nominal) as total'));

        $this->applyFilterTanggal($kategoriTerbesar, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

        if ($cabangId) {
            $kategoriTerbesar->where('id_cabang', $cabangId);
        }

        $kategoriTerbesar = $kategoriTerbesar
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->first();

        // ======================================================
        // LAPORAN BULANAN + CHART
        // ======================================================

        $rangeBulan = $this->getRangeBulan($tanggalAwal, $tanggalAkhir);

        $laporan = [];
        $chartLabels = [];
        $chartLabaBersih = [];

        foreach ($rangeBulan as $rb) {

            $tahunLoop = $rb['tahun'];
            $bulanLoop = $rb['bulan'];

            // PENJUALAN
            $penjualan = DB::table('penjualan')
                ->whereYear('tgl_penjualan', $tahunLoop)
                ->whereMonth('tgl_penjualan', $bulanLoop);

            $this->applyFilterTanggal($penjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

            if ($cabangId) {
                $penjualan->where('id_cabang', $cabangId);
            }

            $penjualan = $penjualan->sum('total_bayar');

            // PEMBELIAN
            $pembelian = DB::table('pembelian')
                ->whereYear('tgl_pembelian', $tahunLoop)
                ->whereMonth('tgl_pembelian', $bulanLoop);

            $this->applyFilterTanggal($pembelian, $tanggalAwal, $tanggalAkhir, 'tgl_pembelian');

            if ($cabangId) {
                $pembelian->where('id_cabang', $cabangId);
            }

            $pembelian = $pembelian->sum('total_bayar');

            // PENGELUARAN
            $pengeluaran = DB::table('pengeluaran')
                ->whereYear('tgl_pengeluaran', $tahunLoop)
                ->whereMonth('tgl_pengeluaran', $bulanLoop);

            $this->applyFilterTanggal($pengeluaran, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

            if ($cabangId) {
                $pengeluaran->where('id_cabang', $cabangId);
            }

            $pengeluaran = $pengeluaran->sum('nominal');

            // LABA KOTOR BULANAN
            $labaKotorBulanan = DB::table('detail_penjualan')
                ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
                ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
                ->whereYear('penjualan.tgl_penjualan', $tahunLoop)
                ->whereMonth('penjualan.tgl_penjualan', $bulanLoop);

            $this->applyFilterTanggal($labaKotorBulanan, $tanggalAwal, $tanggalAkhir, 'penjualan.tgl_penjualan');

            if ($cabangId) {
                $labaKotorBulanan->where('penjualan.id_cabang', $cabangId);
            }

            $labaKotorBulanan = $labaKotorBulanan
                ->selectRaw('
                    SUM(
                        (detail_penjualan.harga_jual - produk.harga_beli)
                        * detail_penjualan.jumlah
                    ) as laba
                ')
                ->value('laba');

            $labaKotorBulanan = $labaKotorBulanan ?? 0;

            // =====================================
            // HARGA POKOK PENJUALAN (HPP)
            // =====================================

            $hppBulanan = $penjualan - $labaKotorBulanan;

            if ($hppBulanan < 0) {
                $hppBulanan = 0;
            }

            // =====================================
            // LABA BERSIH
            // =====================================

            $labaBersihBulanan = $labaKotorBulanan - $pengeluaran;

            $laporan[] = [
                'bulan'         => $rb['label'],
                'penjualan'     => $penjualan,
                'hpp'           => $hppBulanan,
                'laba_kotor'    => $labaKotorBulanan,
                'pengeluaran'   => $pengeluaran,
                'laba_bersih'   => $labaBersihBulanan,
            ];

            $chartLabels[] = $rb['label'];
            $chartLabaBersih[] = $labaBersihBulanan;
        }

        // ======================================================
        // CHART KATEGORI PRODUK
        // ======================================================

        $kategoriProduk = DB::table('detail_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan');

        $this->applyFilterTanggal($kategoriProduk, $tanggalAwal, $tanggalAkhir, 'penjualan.tgl_penjualan');

        if ($cabangId) {
            $kategoriProduk->where('penjualan.id_cabang', $cabangId);
        }

        $kategoriProduk = $kategoriProduk
            ->select('kategori_produk.nama_kategori', DB::raw('SUM(detail_penjualan.subtotal) as total'))
            ->groupBy('kategori_produk.nama_kategori')
            ->get();

        $kategoriLabels = $kategoriProduk->pluck('nama_kategori');
        $kategoriData   = $kategoriProduk->pluck('total');

        // ======================================================
        // PRODUK TOP
        // ======================================================

        $produkTop = DB::table('detail_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan');

        $this->applyFilterTanggal($produkTop, $tanggalAwal, $tanggalAkhir, 'penjualan.tgl_penjualan');

        if ($cabangId) {
            $produkTop->where('penjualan.id_cabang', $cabangId);
        }

        $produkTop = $produkTop
            ->select('produk.nama_produk', DB::raw('SUM(detail_penjualan.subtotal) as total'))
            ->groupBy('produk.nama_produk')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ======================================================
        // FILTER BARIS YANG ADA DATANYA (biar pagination akurat)
        // ======================================================

        $laporanFiltered = array_values(array_filter($laporan, function ($item) {

            return $item['penjualan'] > 0 ||

                $item['hpp'] > 0 ||

                $item['laba_kotor'] > 0 ||

                $item['laba_bersih'] != 0;

        }));

// ======================================================
// PAGINATION MANUAL UNTUK ARRAY (chart tetap pakai $laporan full)
// ======================================================

$limit = $request->get('limit', 10);
$page  = $request->get('page', 1);

$perPage = ($limit === 'all')
    ? max(count($laporanFiltered), 1)
    : (int) $limit;

$currentItems = array_slice($laporanFiltered, ($page - 1) * $perPage, $perPage);

$laporanTable = new LengthAwarePaginator(
    $currentItems,
    count($laporanFiltered),
    $perPage,
    $page,
    [
        'path'  => $request->url(),
        'query' => $request->query(),
    ]
);

        return view(
    'superadmin.laporan.Laporan-labarugi',
    compact(
        'cabang',
        'totalPenjualan',
        'totalPembelian',
        'totalPengeluaran',
        'labaKotor',
        'labaBersih',
        'kategoriTerbesar',
        'laporan',
        'laporanTable',
        'chartLabels',
        'chartLabaBersih',
        'kategoriLabels',
        'kategoriData',
        'produkTop'
    )
);
    }

    // =====================================
    // EXPORT PDF LABA RUGI
    // =====================================

    public function exportPdf(Request $request)
    {
        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $cabangId     = $request->id_cabang;

        $rangeBulan = $this->getRangeBulan($tanggalAwal, $tanggalAkhir);

        $laporan = [];

        foreach ($rangeBulan as $rb) {

            $tahunLoop = $rb['tahun'];
            $bulanLoop = $rb['bulan'];

            $penjualan = DB::table('penjualan')
                ->whereYear('tgl_penjualan', $tahunLoop)
                ->whereMonth('tgl_penjualan', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($penjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

            $penjualan = $penjualan->sum('total_bayar');

            $pembelian = DB::table('pembelian')
                ->whereYear('tgl_pembelian', $tahunLoop)
                ->whereMonth('tgl_pembelian', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($pembelian, $tanggalAwal, $tanggalAkhir, 'tgl_pembelian');

            $pembelian = $pembelian->sum('total_bayar');

            $pengeluaran = DB::table('pengeluaran')
                ->whereYear('tgl_pengeluaran', $tahunLoop)
                ->whereMonth('tgl_pengeluaran', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($pengeluaran, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

            $pengeluaran = $pengeluaran->sum('nominal');

            $labaKotor  = $penjualan - $pembelian;
            $labaBersih = $labaKotor - $pengeluaran;

            $laporan[] = [
                'bulan'       => $rb['label'],
                'penjualan'   => $penjualan,
                'pembelian'   => $pembelian,
                'pengeluaran' => $pengeluaran,
                'laba_kotor'  => $labaKotor,
                'laba_bersih' => $labaBersih,
            ];
        }

        // CABANG
        $namaCabang = 'Semua Cabang';

        if ($cabangId) {
            $cabang = DB::table('cabang')->where('id_cabang', $cabangId)->first();
            $namaCabang = $cabang->nama_cabang ?? 'Semua Cabang';
        }

        $pdf = Pdf::loadView(
            'superadmin.laporan.pdf.LaporanLabaRugiPdf',
            [
                'laporan'      => $laporan,
                'tanggalAwal'  => $tanggalAwal,
                'tanggalAkhir' => $tanggalAkhir,
                'namaCabang'   => $namaCabang,
            ]
        );

        return $pdf->download('laporan-laba-rugi.pdf');
    }

    // =====================================
    // EXPORT EXCEL LABA RUGI
    // =====================================

    public function exportExcel(Request $request)
    {
        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $cabangId     = $request->id_cabang;

        $rangeBulan = $this->getRangeBulan($tanggalAwal, $tanggalAkhir);

        $laporan = [];

        foreach ($rangeBulan as $rb) {

            $tahunLoop = $rb['tahun'];
            $bulanLoop = $rb['bulan'];

            $penjualan = DB::table('penjualan')
                ->whereYear('tgl_penjualan', $tahunLoop)
                ->whereMonth('tgl_penjualan', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($penjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

            $penjualan = $penjualan->sum('total_bayar');

            $pembelian = DB::table('pembelian')
                ->whereYear('tgl_pembelian', $tahunLoop)
                ->whereMonth('tgl_pembelian', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($pembelian, $tanggalAwal, $tanggalAkhir, 'tgl_pembelian');

            $pembelian = $pembelian->sum('total_bayar');

            $pengeluaran = DB::table('pengeluaran')
                ->whereYear('tgl_pengeluaran', $tahunLoop)
                ->whereMonth('tgl_pengeluaran', $bulanLoop)
                ->when($cabangId, fn($q) => $q->where('id_cabang', $cabangId));

            $this->applyFilterTanggal($pengeluaran, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

            $pengeluaran = $pengeluaran->sum('nominal');

            $laporan[] = [
                'bulan'       => $rb['label'],
                'penjualan'   => $penjualan,
                'pembelian'   => $pembelian,
                'laba_kotor'  => $penjualan - $pembelian,
                'pengeluaran' => $pengeluaran,
                'laba_bersih' => ($penjualan - $pembelian) - $pengeluaran,
            ];
        }

        // CABANG
        $namaCabang = 'Semua Cabang';

        if ($cabangId) {
            $cabang = DB::table('cabang')->where('id_cabang', $cabangId)->first();
            $namaCabang = $cabang->nama_cabang ?? 'Semua Cabang';
        }

        return Excel::download(
            new LaporanLabaRugiExport(
                $laporan,
                $tanggalAwal,
                $tanggalAkhir,
                $namaCabang
            ),
            'laporan-laba-rugi.xlsx'
        );
    }

    // =====================================
    // HELPER: FILTER TANGGAL (reusable, sama seperti Pembelian & Pengeluaran)
    // =====================================

    private function applyFilterTanggal($query, $tanggalAwal, $tanggalAkhir, $kolom)
    {
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereDate($kolom, '>=', $tanggalAwal)
                  ->whereDate($kolom, '<=', $tanggalAkhir);
        } elseif ($tanggalAwal) {
            $query->whereDate($kolom, '>=', $tanggalAwal);
        } elseif ($tanggalAkhir) {
            $query->whereDate($kolom, '<=', $tanggalAkhir);
        }

        return $query;
    }

    // =====================================
    // HELPER: DAFTAR BULAN UNTUK BREAKDOWN
    // Kalau ada rentang tanggal custom -> ambil bulan2 yang dilalui rentang tsb (bisa lintas tahun)
    // Kalau tidak ada filter -> default 12 bulan tahun berjalan
    // =====================================

    private function getRangeBulan($tanggalAwal, $tanggalAkhir)
    {
        $rangeBulan = [];

        if ($tanggalAwal && $tanggalAkhir) {

            $start = new \DateTime(date('Y-m-01', strtotime($tanggalAwal)));
            $end   = new \DateTime(date('Y-m-01', strtotime($tanggalAkhir)));

            while ($start <= $end) {

                $rangeBulan[] = [
                    'tahun' => (int) $start->format('Y'),
                    'bulan' => (int) $start->format('n'),
                    'label' => $start->format('M Y'),
                ];

                $start->modify('+1 month');
            }

        } else {

            $tahunSekarang = date('Y');

            for ($i = 1; $i <= 12; $i++) {

                $rangeBulan[] = [
                    'tahun' => $tahunSekarang,
                    'bulan' => $i,
                    'label' => date('M', mktime(0, 0, 0, $i, 1)),
                ];
            }
        }

        return $rangeBulan;
    }
}