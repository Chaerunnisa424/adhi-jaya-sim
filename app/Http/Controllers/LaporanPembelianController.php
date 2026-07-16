<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPembelianExport;

use App\Models\Cabang;

class LaporanPembelianController extends Controller
{
    public function index(Request $request)
    {
        // =====================================
        // AMBIL FILTER
        // =====================================

        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $cabangId     = $request->id_cabang;

        // =====================================
        // DATA CABANG
        // =====================================

        $cabang = Cabang::orderBy('nama_cabang')->get();

        // =====================================
        // QUERY DASAR PEMBELIAN
        // =====================================

        $queryPembelian = DB::table('pembelian');

        $this->applyFilterTanggal($queryPembelian, $tanggalAwal, $tanggalAkhir, 'tgl_pembelian');

        if ($cabangId) {
            $queryPembelian->where('id_cabang', $cabangId);
        }

        // =====================================
        // CARD
        // =====================================

        $totalPembelian = (clone $queryPembelian)->sum('total_bayar');
        $totalTransaksi = (clone $queryPembelian)->count();
        $supplierAktif  = (clone $queryPembelian)->distinct('id_supplier')->count('id_supplier');

        // =====================================
        // TOTAL ITEM DIBELI
        // =====================================

        $totalItemDibeli = DB::table('detail_pembelian')
            ->join('pembelian', 'detail_pembelian.id_pembelian', '=', 'pembelian.id_pembelian');

        $this->applyFilterTanggal($totalItemDibeli, $tanggalAwal, $tanggalAkhir, 'pembelian.tgl_pembelian');

        if ($cabangId) {
            $totalItemDibeli->where('pembelian.id_cabang', $cabangId);
        }

        $totalItemDibeli = $totalItemDibeli->sum('detail_pembelian.jumlah');

        // =====================================
        // GRAFIK PEMBELIAN BULANAN
        // =====================================

        $grafikQuery = DB::table('pembelian');

        if ($cabangId) {
            $grafikQuery->where('id_cabang', $cabangId);
        }

        if ($tanggalAwal && $tanggalAkhir) {
            // pakai rentang tanggal yang dipilih
            $grafikQuery->whereDate('tgl_pembelian', '>=', $tanggalAwal)
                        ->whereDate('tgl_pembelian', '<=', $tanggalAkhir);

            $tahunGrafik = date('Y', strtotime($tanggalAwal));
        } else {
            // default: tahun berjalan
            $grafikQuery->whereYear('tgl_pembelian', date('Y'));
            $tahunGrafik = date('Y');
        }

        $grafikPembelian = $grafikQuery
            ->selectRaw('MONTH(tgl_pembelian) as bulan, SUM(total_bayar) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labelBulan = [];
        $dataPembelian = [];

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        for ($i = 1; $i <= 12; $i++) {
            $labelBulan[] = $namaBulan[$i];
            $found = $grafikPembelian->firstWhere('bulan', $i);
            $dataPembelian[] = $found ? (int) $found->total : 0;
        }

        // =====================================
        // TOP SUPPLIER
        // =====================================

        $topSupplier = DB::table('pembelian')
            ->join('supplier', 'pembelian.id_supplier', '=', 'supplier.id_supplier')
            ->select('supplier.nama_supplier', DB::raw('SUM(pembelian.total_bayar) as total_pembelian'));

        $this->applyFilterTanggal($topSupplier, $tanggalAwal, $tanggalAkhir, 'pembelian.tgl_pembelian');

        if ($cabangId) {
            $topSupplier->where('pembelian.id_cabang', $cabangId);
        }

        $topSupplier = $topSupplier
            ->groupBy('supplier.nama_supplier')
            ->orderByDesc('total_pembelian')
            ->limit(5)
            ->get();

        // =====================================
// RIWAYAT PEMBELIAN
// =====================================

$limit = $request->limit ?? 10;

$riwayatPembelian = DB::table('pembelian')
    ->join('supplier', 'pembelian.id_supplier', '=', 'supplier.id_supplier')
    ->leftJoin('cabang', 'pembelian.id_cabang', '=', 'cabang.id_cabang')
    ->select('pembelian.*', 'supplier.nama_supplier', 'cabang.nama_cabang');

$this->applyFilterTanggal($riwayatPembelian, $tanggalAwal, $tanggalAkhir, 'pembelian.tgl_pembelian');

if ($cabangId) {
    $riwayatPembelian->where('pembelian.id_cabang', $cabangId);
}

$riwayatPembelian = $riwayatPembelian
    ->orderByDesc('pembelian.tgl_pembelian')
    ->paginate($limit)
    ->appends($request->query());

        // =====================================
        // RETURN VIEW
        // =====================================

        return view('superadmin.laporan.LaporanPembelian', compact(
            'totalPembelian',
            'totalTransaksi',
            'supplierAktif',
            'totalItemDibeli',
            'labelBulan',
            'dataPembelian',
            'topSupplier',
            'riwayatPembelian',
            'cabang'
        ) + ['tahunGrafik' => $tahunGrafik]);
    }

    // =====================================
    // EXPORT PDF
    // =====================================

    public function exportPdf(Request $request)
    {
        $query = DB::table('pembelian')
            ->join('supplier', 'pembelian.id_supplier', '=', 'supplier.id_supplier')
            ->leftJoin('cabang', 'pembelian.id_cabang', '=', 'cabang.id_cabang')
            ->select('pembelian.*', 'supplier.nama_supplier', 'cabang.nama_cabang');

        $namaCabang = null;

        $this->applyFilterTanggal($query, $request->tanggal_awal, $request->tanggal_akhir, 'tgl_pembelian');

        if ($request->id_cabang) {
            $query->where('pembelian.id_cabang', $request->id_cabang);

            $cabang = DB::table('cabang')->where('id_cabang', $request->id_cabang)->first();

            if ($cabang) {
                $namaCabang = $cabang->nama_cabang;
            }
        }

        $data = $query->orderByDesc('tgl_pembelian')->get();

        $pdf = Pdf::loadView(
            'superadmin.laporan.pdf.LaporanPembelianPdf',
            [
                'data' => $data,
                'namaCabang' => $namaCabang,
                'tanggalAwal' => $request->tanggal_awal,
                'tanggalAkhir' => $request->tanggal_akhir,
            ]
        );

        return $pdf->download('laporan-pembelian.pdf');
    }

    // =====================================
    // EXPORT EXCEL
    // =====================================

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanPembelianExport(
                $request->tanggal_awal,
                $request->tanggal_akhir,
                $request->id_cabang
            ),
            'laporan-pembelian.xlsx'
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