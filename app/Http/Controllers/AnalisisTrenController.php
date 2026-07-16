<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Cabang;

class AnalisisTrenController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $kategoriList = DB::table('kategori_produk')->orderBy('nama_kategori')->get();
        $produkList   = DB::table('produk')->orderBy('nama_produk')->get();
        $cabangList   = Cabang::orderBy('nama_cabang')->get();

        return view('superadmin.analisis-tren', compact('kategoriList', 'produkList', 'cabangList'));
    }

    /*
    |--------------------------------------------------------------------------
    | DATA UNTUK CHART.JS + TABEL (dipanggil via fetch dari view)
    |--------------------------------------------------------------------------
    */
    public function data(Request $request)
    {
        // ---- Normalisasi: string kosong dari dropdown "Semua ..." jadi null ----
        $request->merge([
            'kategori'  => $request->filled('kategori')  ? $request->kategori  : null,
            'produk'    => $request->filled('produk')    ? $request->produk    : null,
            'id_cabang' => $request->filled('id_cabang') ? $request->id_cabang : null,
        ]);

        $request->validate([
            'mode'            => 'required|in:kategori,produk',
            'granularitas'    => 'required|in:harian,mingguan,bulanan',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
            'id_cabang'       => 'nullable|integer',
            'kategori'        => 'nullable|integer',
            'produk'          => 'nullable|integer',
        ]);

        $granularitas = $request->granularitas;
        $rows         = $this->buildTrenQuery($request)->get();

        // ---- Urutkan tanggal mentah (masih format tanggal asli, sortable) ----
        $periodeRawList = $rows->pluck('periode')->unique()->sort()->values();

        // ---- Mapping tanggal asli -> label yang enak dibaca ----
        $periodeLabelMap = $periodeRawList->mapWithKeys(
            fn ($raw) => [$raw => $this->formatPeriodeLabel($raw, $granularitas)]
        );
        $periodes = $periodeRawList->map(fn ($raw) => $periodeLabelMap[$raw])->values();

        // ---- Label kategori/produk unik ----
        $labels = $rows->pluck('label')->unique()->values();

        // ---- Batasi ke 5 teratas kalau tidak difilter ke 1 kategori/produk ----
        if (!$request->kategori && !$request->produk) {
            $totalPerLabel = $rows->groupBy('label')
                ->map(fn ($g) => $g->sum('total_penjualan'))
                ->sortDesc()
                ->keys()
                ->take(5);

            $labels = $labels->filter(fn ($l) => $totalPerLabel->contains($l))->values();
        }

        // ---- Dataset per label, dua metrik sekaligus (qty & rp) ----
        $datasets = $labels->map(function ($label) use ($rows, $periodeRawList) {
            $dataByPeriode = $rows->where('label', $label)->keyBy('periode');

            return [
                'label' => $label,
                'qty'   => $periodeRawList->map(fn ($raw) => (float) ($dataByPeriode[$raw]->qty_terjual ?? 0))->values(),
                'rp'    => $periodeRawList->map(fn ($raw) => (float) ($dataByPeriode[$raw]->total_penjualan ?? 0))->values(),
            ];
        });

        // ---- Tabel rincian: ganti tanggal mentah jadi label yang enak dibaca ----
        $table = $rows->whereIn('label', $labels)->values()->map(function ($row) use ($periodeLabelMap) {
            $row->periode = $periodeLabelMap[$row->periode];
            return $row;
        });

        return response()->json([
            'periodes' => $periodes,
            'datasets' => $datasets,
            'table'    => $table,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY UTAMA (DIPAKAI data())
    |--------------------------------------------------------------------------
    */
    private function buildTrenQuery(Request $request)
    {
        $mode         = $request->mode;
        $granularitas = $request->granularitas;
        $cabangId     = $request->id_cabang;

        // Pengelompokan waktu SELALU menghasilkan tanggal asli (bukan nomor minggu
        // seperti "2026-18"), supaya bisa diformat jadi label yang enak dibaca
        $groupWaktu = match ($granularitas) {
            'bulanan'  => "DATE_FORMAT(penjualan.tgl_penjualan, '%Y-%m-01')",
            'mingguan' => "DATE(DATE_SUB(penjualan.tgl_penjualan, INTERVAL WEEKDAY(penjualan.tgl_penjualan) DAY))", // Senin di minggu itu
            default    => "DATE(penjualan.tgl_penjualan)", // harian
        };

        $groupDimensi = $mode === 'kategori'
            ? 'kategori_produk.nama_kategori'
            : 'produk.nama_produk';

        // Nama cabang: spesifik kalau difilter, "Semua Cabang" kalau tidak
        $namaCabangSelect = $cabangId
            ? DB::raw('MAX(cabang.nama_cabang) as nama_cabang')
            : DB::raw("'Semua Cabang' as nama_cabang");

        $query = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->leftJoin('cabang', 'penjualan.id_cabang', '=', 'cabang.id_cabang')
            ->select(
                DB::raw("$groupWaktu as periode"),
                DB::raw("$groupDimensi as label"),
                $namaCabangSelect,
                DB::raw('SUM(detail_penjualan.jumlah) as qty_terjual'),
                DB::raw('SUM(detail_penjualan.subtotal) as total_penjualan')
            )
            ->groupBy(DB::raw($groupWaktu), DB::raw($groupDimensi))
            ->orderBy('periode');

        if ($request->tanggal_mulai && $request->tanggal_selesai) {
            $query->whereBetween('penjualan.tgl_penjualan', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59',
            ]);
        } elseif ($request->tanggal_mulai) {
            $query->whereDate('penjualan.tgl_penjualan', '>=', $request->tanggal_mulai);
        } elseif ($request->tanggal_selesai) {
            $query->whereDate('penjualan.tgl_penjualan', '<=', $request->tanggal_selesai);
        }

        if ($cabangId) {
            $query->where('penjualan.id_cabang', $cabangId);
        }
        if ($mode === 'kategori' && $request->kategori) {
            $query->where('produk.id_kategori', $request->kategori);
        }
        if ($mode === 'produk' && $request->produk) {
            $query->where('detail_penjualan.id_produk', $request->produk);
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT LABEL PERIODE (tanggal asli -> teks yang enak dibaca)
    |--------------------------------------------------------------------------
    */
    private function formatPeriodeLabel(string $rawDate, string $granularitas): string
    {
        $tgl = Carbon::parse($rawDate);

        $bulanSingkat = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
        $bulanPanjang = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

        if ($granularitas === 'bulanan') {
            return $bulanPanjang[$tgl->month] . ' ' . $tgl->year;
        }

        if ($granularitas === 'mingguan') {
            $akhir = $tgl->copy()->addDays(6);
            return $tgl->format('d') . ' ' . $bulanSingkat[$tgl->month]
                . ' - ' . $akhir->format('d') . ' ' . $bulanSingkat[$akhir->month] . ' ' . $akhir->year;
        }

        // harian
        return $tgl->format('d') . ' ' . $bulanSingkat[$tgl->month] . ' ' . $tgl->year;
    }
}