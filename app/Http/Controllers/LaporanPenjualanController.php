<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPenjualanExport;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        // =====================================
        // FILTER
        // =====================================

        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $cabangId     = $request->id_cabang;

        // =====================================
        // DATA CABANG
        // =====================================

        $cabang = Cabang::orderBy('nama_cabang')->get();

        // =====================================
        // QUERY DASAR
        // =====================================

        $queryPenjualan = DB::table('penjualan');

        $this->applyFilterTanggal($queryPenjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

        if ($cabangId) {
            $queryPenjualan->where('id_cabang', $cabangId);
        }

        // =====================================
        // CARD
        // =====================================

        $totalPenjualan = (clone $queryPenjualan)->sum('total_bayar');
        $totalTransaksi = (clone $queryPenjualan)->count();

        // =====================================
        // TOTAL ITEM TERJUAL
        // =====================================

        $totalItemTerjual = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan');

        $this->applyFilterTanggal($totalItemTerjual, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

        if ($cabangId) {
            $totalItemTerjual->where('penjualan.id_cabang', $cabangId);
        }

        $totalItemTerjual = $totalItemTerjual->sum('jumlah');

        // =====================================
        // RATA-RATA PENJUALAN
        // =====================================

        $rataPenjualan = $totalTransaksi > 0
            ? $totalPenjualan / $totalTransaksi
            : 0;

        // =====================================
        // GRAFIK PENJUALAN BULANAN
        // =====================================

        $grafikQuery = DB::table('penjualan');

        if ($cabangId) {
            $grafikQuery->where('id_cabang', $cabangId);
        }

        if ($tanggalAwal && $tanggalAkhir) {
            $grafikQuery->whereDate('tgl_penjualan', '>=', $tanggalAwal)
                        ->whereDate('tgl_penjualan', '<=', $tanggalAkhir);

            $tahunGrafik = date('Y', strtotime($tanggalAwal));
        } else {
            $grafikQuery->whereYear('tgl_penjualan', date('Y'));
            $tahunGrafik = date('Y');
        }

        $grafikPenjualan = $grafikQuery
            ->selectRaw('MONTH(tgl_penjualan) as bulan, SUM(total_bayar) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // =====================================
        // FORMAT DATA GRAFIK
        // =====================================

        $labelBulan = [];
        $dataPenjualan = [];

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        for ($i = 1; $i <= 12; $i++) {
            $labelBulan[] = $namaBulan[$i];
            $found = $grafikPenjualan->firstWhere('bulan', $i);
            $dataPenjualan[] = $found ? (int) $found->total : 0;
        }

        // =====================================
        // GRAFIK KATEGORI PRODUK
        // =====================================

        $kategoriPenjualan = DB::table('detail_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->select(
                'kategori_produk.nama_kategori',
                DB::raw('SUM(detail_penjualan.jumlah) as total')
            );

        $this->applyFilterTanggal($kategoriPenjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

        if ($cabangId) {
            $kategoriPenjualan->where('penjualan.id_cabang', $cabangId);
        }

        $kategoriPenjualan = $kategoriPenjualan
            ->groupBy('kategori_produk.nama_kategori')
            ->get();

        $labelKategori = $kategoriPenjualan->pluck('nama_kategori');
        $dataKategori  = $kategoriPenjualan->pluck('total');

        // =====================================
// RIWAYAT PENJUALAN
// =====================================

$limit = $request->limit ?? 10;

$riwayatPenjualan = DB::table('penjualan')
    ->join('users', 'penjualan.id_user', '=', 'users.id_user')
    ->leftJoin('cabang', 'penjualan.id_cabang', '=', 'cabang.id_cabang')
    ->leftJoin('detail_penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
    ->select(
        'penjualan.*',
        'users.nama_lengkap',
        'cabang.nama_cabang',
        DB::raw('SUM(detail_penjualan.jumlah) as total_item')
    );

$this->applyFilterTanggal($riwayatPenjualan, $tanggalAwal, $tanggalAkhir, 'tgl_penjualan');

if ($cabangId) {
    $riwayatPenjualan->where('penjualan.id_cabang', $cabangId);
}

$riwayatPenjualan = $riwayatPenjualan
    ->groupBy(
        'penjualan.id_penjualan',
        'users.nama_lengkap',
        'cabang.nama_cabang',
        'penjualan.kode_transaksi',
        'penjualan.tgl_penjualan',
        'penjualan.total_bayar',
        'penjualan.id_user',
        'penjualan.id_cabang',
        'penjualan.metode_pembayaran',
        'penjualan.created_at',
        'penjualan.updated_at'
    )
    ->orderByDesc('tgl_penjualan')
    ->paginate($limit)
    ->appends($request->query());

        // =====================================
        // RETURN VIEW
        // =====================================

        return view('superadmin.laporan.LaporanPenjualan', compact(
            'totalPenjualan',
            'totalTransaksi',
            'totalItemTerjual',
            'rataPenjualan',
            'labelBulan',
            'dataPenjualan',
            'labelKategori',
            'dataKategori',
            'riwayatPenjualan',
            'cabang'
        ) + ['tahunGrafik' => $tahunGrafik]);
    }


    // =====================================
    // EXPORT PDF
    // =====================================

    public function exportPdf(Request $request)
    {
        $query = DB::table('penjualan')
            ->join('users', 'penjualan.id_user', '=', 'users.id_user')
            ->leftJoin('cabang', 'penjualan.id_cabang', '=', 'cabang.id_cabang')
            ->leftJoin('detail_penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
            ->select(
                'penjualan.*',
                'users.nama_lengkap',
                'cabang.nama_cabang',
                DB::raw('COALESCE(SUM(detail_penjualan.jumlah),0) as total_item')
            )
            ->groupBy(
                'penjualan.id_penjualan',
                'users.nama_lengkap',
                'cabang.nama_cabang'
            );

        $namaCabang = null;

        $this->applyFilterTanggal($query, $request->tanggal_awal, $request->tanggal_akhir, 'tgl_penjualan');

        if ($request->id_cabang) {
            $query->where('penjualan.id_cabang', $request->id_cabang);

            $cabang = DB::table('cabang')->where('id_cabang', $request->id_cabang)->first();

            if ($cabang) {
                $namaCabang = $cabang->nama_cabang;
            }
        }

        $data = $query->orderByDesc('tgl_penjualan')->get();

        $pdf = Pdf::loadView(
            'superadmin.laporan.pdf.LaporanPenjualanPdf',
            [
                'data' => $data,
                'namaCabang' => $namaCabang,
                'tanggalAwal' => $request->tanggal_awal,
                'tanggalAkhir' => $request->tanggal_akhir,
            ]
        );

        return $pdf->download('laporan-penjualan.pdf');
    }


    // =====================================
    // EXPORT EXCEL
    // =====================================

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanPenjualanExport(
                $request->tanggal_awal,
                $request->tanggal_akhir,
                $request->id_cabang
            ),
            'laporan-penjualan.xlsx'
        );
    }

    // =====================================
    // HELPER: FILTER TANGGAL (reusable)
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
}