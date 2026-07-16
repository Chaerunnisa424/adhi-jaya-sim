<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cabang;
use App\Exports\AnalisisKeuntunganExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalisisKeuntunganController extends Controller
{
    public function index(Request $request)
    {
        $produkList   = DB::table('produk')->orderBy('nama_produk')->get();
        $cabangList   = Cabang::orderBy('nama_cabang')->get();
        $kategoriList = DB::table('kategori_produk')->orderBy('nama_kategori')->get();

        $analisis = $this->buildQuery($request)->get();

        /*
        |--------------------------------------------------------------------------
        | PAGINATION MANUAL UNTUK TABEL (summary tetap pakai $analisis full)
        |--------------------------------------------------------------------------
        */

        $limit = $request->get('limit', 10);
        $page  = $request->get('page', 1);

        $perPage = ($limit === 'all')
            ? max($analisis->count(), 1)
            : (int) $limit;

        $currentItems = $analisis->slice(($page - 1) * $perPage, $perPage)->values();

        $analisisTable = new LengthAwarePaginator(
            $currentItems,
            $analisis->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view(
            'superadmin.analisis-keuntungan',
            compact(
                'analisis',
                'analisisTable',
                'produkList',
                'cabangList',
                'kategoriList'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */
    public function exportPdf(Request $request)
    {
        $analisis = $this->buildQuery($request)->get();

        $namaCabang   = $this->getNamaCabang($request->id_cabang);
        $namaKategori = $this->getNamaKategori($request->kategori);
        $namaProduk   = $this->getNamaProduk($request->produk);

        $pdf = Pdf::loadView('superadmin.laporan.pdf.AnalisisKeuntunganPdf', [
            'analisis'       => $analisis,
            'namaCabang'     => $namaCabang,
            'namaKategori'   => $namaKategori,
            'namaProduk'     => $namaProduk,
            'tanggalMulai'   => $request->tanggal_mulai,
            'tanggalSelesai' => $request->tanggal_selesai,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('analisis-keuntungan-produk.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */
    public function exportExcel(Request $request)
    {
        $analisis = $this->buildQuery($request)->get();

        return Excel::download(
            new AnalisisKeuntunganExport(
                $analisis,
                $request->tanggal_mulai,
                $request->tanggal_selesai,
                $request->id_cabang,
                $request->kategori,
                $request->produk
            ),
            'analisis-keuntungan-produk.xlsx'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY UTAMA (DIPAKAI index, exportPdf, exportExcel)
    |--------------------------------------------------------------------------
    */
    private function buildQuery(Request $request)
    {
        $tanggalMulai   = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $produk         = $request->produk;
        $cabangId       = $request->id_cabang;
        $kategoriId     = $request->kategori;

        if ($cabangId) {

            $stokSelect = "
                (
                    SELECT COALESCE(sc.stok,0)
                    FROM stok_cabang sc
                    WHERE sc.id_produk = produk.id_produk
                    AND sc.id_cabang = {$cabangId}
                    LIMIT 1
                )
            ";

        } else {

            $stokSelect = "
                (
                    SELECT COALESCE(SUM(sc.stok),0)
                    FROM stok_cabang sc
                    WHERE sc.id_produk = produk.id_produk
                )
            ";
        }

        $query = DB::table('detail_penjualan')

            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id_produk')
            ->join('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->leftJoin('cabang', 'penjualan.id_cabang', '=', 'cabang.id_cabang')

            ->select(
                'produk.id_produk',
                'produk.nama_produk',
                'kategori_produk.nama_kategori',
                DB::raw('MAX(cabang.nama_cabang) as nama_cabang'),
                'produk.harga_beli',
                'produk.harga_jual',
                DB::raw('SUM(detail_penjualan.jumlah) as total_terjual'),
                DB::raw('(produk.harga_jual - produk.harga_beli) as keuntungan_per_item'),
                DB::raw('
                    SUM(
                        (produk.harga_jual - produk.harga_beli)
                        * detail_penjualan.jumlah
                    ) as keuntungan_total
                '),
                DB::raw('
                    (
                        (produk.harga_jual - produk.harga_beli)
                        / produk.harga_jual
                    ) * 100 as margin
                '),
                DB::raw("$stokSelect as stok")
            );

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('penjualan.tgl_penjualan', [
                $tanggalMulai . ' 00:00:00',
                $tanggalSelesai . ' 23:59:59'
            ]);
        } elseif ($tanggalMulai) {
            $query->whereDate('penjualan.tgl_penjualan', '>=', $tanggalMulai);
        } elseif ($tanggalSelesai) {
            $query->whereDate('penjualan.tgl_penjualan', '<=', $tanggalSelesai);
        }

        if ($produk) {
            $query->where('produk.id_produk', $produk);
        }

        if ($cabangId) {
            $query->where('penjualan.id_cabang', $cabangId);
        }

        if ($kategoriId) {
            $query->where('produk.id_kategori', $kategoriId);
        }

        $query->groupBy(
            'produk.id_produk',
            'produk.nama_produk',
            'kategori_produk.nama_kategori',
            'produk.harga_beli',
            'produk.harga_jual'
        );

        $query->orderByDesc('keuntungan_total');

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER NAMA UNTUK HEADER EXPORT
    |--------------------------------------------------------------------------
    */
    private function getNamaCabang($idCabang)
    {
        if (!$idCabang) return 'Semua Cabang';
        $cabang = DB::table('cabang')->where('id_cabang', $idCabang)->first();
        return $cabang ? $cabang->nama_cabang : 'Semua Cabang';
    }

    private function getNamaKategori($idKategori)
    {
        if (!$idKategori) return 'Semua Kategori';
        $kategori = DB::table('kategori_produk')->where('id_kategori', $idKategori)->first();
        return $kategori ? $kategori->nama_kategori : 'Semua Kategori';
    }

    private function getNamaProduk($idProduk)
    {
        if (!$idProduk) return 'Semua Produk';
        $produk = DB::table('produk')->where('id_produk', $idProduk)->first();
        return $produk ? $produk->nama_produk : 'Semua Produk';
    }
}