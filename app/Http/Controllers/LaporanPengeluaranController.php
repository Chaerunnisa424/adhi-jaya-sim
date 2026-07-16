<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\LaporanPengeluaranExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPengeluaranController extends Controller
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

        $query = DB::table('pengeluaran');

        $this->applyFilterTanggal($query, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

        if ($cabangId) {
            $query->where('id_cabang', $cabangId);
        }

        // ======================================================
        // CARD
        // ======================================================

        $totalPengeluaran = (clone $query)->sum('nominal');
        $totalTransaksi   = (clone $query)->count();

        $kategoriTerbesar = (clone $query)
            ->select('kategori', DB::raw('SUM(nominal) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->first();

        $jumlahHari = (clone $query)->distinct('tgl_pengeluaran')->count('tgl_pengeluaran');

        $rataHarian = $jumlahHari > 0
            ? $totalPengeluaran / $jumlahHari
            : 0;

        // ======================================================
        // GRAFIK BULANAN
        // ======================================================

        $grafikBulanan = DB::table('pengeluaran');

        if ($cabangId) {
            $grafikBulanan->where('id_cabang', $cabangId);
        }

        if ($tanggalAwal && $tanggalAkhir) {
            // pakai rentang tanggal yang dipilih
            $grafikBulanan->whereDate('tgl_pengeluaran', '>=', $tanggalAwal)
                          ->whereDate('tgl_pengeluaran', '<=', $tanggalAkhir);

            $tahunGrafik = date('Y', strtotime($tanggalAwal));
        } else {
            // default: tahun berjalan
            $grafikBulanan->whereYear('tgl_pengeluaran', date('Y'));
            $tahunGrafik = date('Y');
        }

        $grafikBulanan = $grafikBulanan
            ->selectRaw('MONTH(tgl_pengeluaran) as bulan')
            ->selectRaw('SUM(nominal) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // ======================================================
        // FORMAT DATA GRAFIK
        // ======================================================

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $labelBulan = [];
        $dataPengeluaran = [];

        for ($i = 1; $i <= 12; $i++) {
            $labelBulan[] = $namaBulan[$i];

            $found = $grafikBulanan->firstWhere('bulan', $i);

            $dataPengeluaran[] = $found ? (float) $found->total : 0;
        }

        // ======================================================
        // GRAFIK KATEGORI
        // ======================================================

        $grafikKategori = DB::table('pengeluaran');

        $this->applyFilterTanggal($grafikKategori, $tanggalAwal, $tanggalAkhir, 'tgl_pengeluaran');

        if ($cabangId) {
            $grafikKategori->where('id_cabang', $cabangId);
        }

        $grafikKategori = $grafikKategori
            ->select('kategori', DB::raw('SUM(nominal) as total'))
            ->groupBy('kategori')
            ->get();

        $labelKategori = $grafikKategori->pluck('kategori');
        $dataKategori  = $grafikKategori->pluck('total');

        // ======================================================
// RIWAYAT PENGELUARAN
// ======================================================

$limit = $request->limit ?? 10;

$riwayatPengeluaran = DB::table('pengeluaran')
    ->join('users', 'pengeluaran.id_user', '=', 'users.id_user')
    ->leftJoin('cabang', 'pengeluaran.id_cabang', '=', 'cabang.id_cabang')
    ->select('pengeluaran.*', 'users.nama_lengkap', 'cabang.nama_cabang');

$this->applyFilterTanggal($riwayatPengeluaran, $tanggalAwal, $tanggalAkhir, 'pengeluaran.tgl_pengeluaran');

if ($cabangId) {
    $riwayatPengeluaran->where('pengeluaran.id_cabang', $cabangId);
}

$riwayatPengeluaran = $riwayatPengeluaran
    ->orderByDesc('tgl_pengeluaran')
    ->paginate($limit)
    ->appends($request->query());

        // ======================================================
        // RETURN VIEW
        // ======================================================

        return view(
            'superadmin.laporan.LaporanPengeluaran',
            compact(
                'cabang',
                'totalPengeluaran',
                'totalTransaksi',
                'kategoriTerbesar',
                'rataHarian',
                'labelBulan',
                'dataPengeluaran',
                'labelKategori',
                'dataKategori',
                'riwayatPengeluaran'
            ) + ['tahunGrafik' => $tahunGrafik]
        );
    }

    // =====================================
    // EXPORT PDF
    // =====================================

    public function exportPdf(Request $request)
    {
        $query = DB::table('pengeluaran')
            ->leftJoin('cabang', 'pengeluaran.id_cabang', '=', 'cabang.id_cabang')
            ->select('pengeluaran.*', 'cabang.nama_cabang');

        $namaCabang = null;

        $this->applyFilterTanggal($query, $request->tanggal_awal, $request->tanggal_akhir, 'tgl_pengeluaran');

        if ($request->id_cabang) {
            $query->where('pengeluaran.id_cabang', $request->id_cabang);

            $cabang = DB::table('cabang')->where('id_cabang', $request->id_cabang)->first();

            if ($cabang) {
                $namaCabang = $cabang->nama_cabang;
            }
        }

        $data = $query->orderByDesc('tgl_pengeluaran')->get();

        $pdf = Pdf::loadView(
            'superadmin.laporan.pdf.LaporanPengeluaranPdf',
            [
                'data' => $data,
                'namaCabang' => $namaCabang,
                'tanggalAwal' => $request->tanggal_awal,
                'tanggalAkhir' => $request->tanggal_akhir,
            ]
        );

        return $pdf->download('laporan-pengeluaran.pdf');
    }

    // =====================================
    // EXPORT EXCEL
    // =====================================

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanPengeluaranExport(
                $request->tanggal_awal,
                $request->tanggal_akhir,
                $request->id_cabang
            ),
            'laporan-pengeluaran.xlsx'
        );
    }

    // =====================================
    // HELPER: FILTER TANGGAL (reusable, sama seperti di Pembelian)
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