<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

use App\Models\ForecastKategori;
use App\Models\KategoriProduk;
use App\Models\Cabang;
// use App\Models\RiwayatModel;

class ForecastKategoriController extends Controller
{

    /**
     * =========================================
     * HALAMAN ANALISIS PERMINTAAN
     * =========================================
     */
    public function index()
    {
        $kategoriModel = [
            'Insektisida', 'Fungisida', 'Moluskisida',
            'Rodentisida', 'Herbisida', 'Nutrisi'
        ];

        $kategoriList = KategoriProduk::whereIn('nama_kategori', $kategoriModel)
            ->orderBy('nama_kategori')
            ->get();

        $forecast = ForecastKategori::with(['kategori', 'cabang'])
            ->orderBy('id_forecast_kategori', 'desc')
            ->get();

        return view(
            'superadmin.analisis-permintaan',
            compact('kategoriList', 'forecast')
        );
    }

    /**
     * =========================================
     * PREDIKSI AI FLASK
     * =========================================
     */
    public function predict(Request $request)
    {

        // =====================================
        // VALIDASI
        // =====================================
        $request->validate([

            'bulan' => 'required|integer|min:1|max:12',

            'minggu' => 'required|integer|min:1|max:4',

            'musim' => 'required|string',

            'kategori' => 'required'

        ]);


        try {

            // =====================================
            // AMBIL DATA KATEGORI
            // =====================================
            $kategori = KategoriProduk::findOrFail(
                $request->kategori
            );


            // =====================================
            // AMBIL CABANG AKTIF
            // (sementara: cabang pertama/toko utama,
            //  nanti diganti $request->id_cabang kalau
            //  form sudah punya pilihan cabang)
            // =====================================
            $idCabangAktif = Cabang::orderBy('id_cabang')
                                ->value('id_cabang');

            if (!$idCabangAktif) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data cabang belum tersedia. Tambahkan cabang terlebih dahulu.'
                ], 400);
            }


            // =====================================
            // KONVERSI:
            // BULAN + MINGGU LOKAL
            // MENJADI MINGGU GLOBAL
            // =====================================
            $mingguGlobal =
                (($request->bulan - 1) * 4)
                + $request->minggu;


            // =====================================
            // REQUEST KE FLASK API
            // =====================================
            $response = Http::timeout(30)->post(
                'http://127.0.0.1:5000/predict',
                [

                    'tahun' => (int) date('Y'),

                    'minggu' => (int) $mingguGlobal,

                    'musim' => $request->musim,

                    'kategori' => $kategori->nama_kategori

                ]
            );


            if (!$response->successful()) {

                return response()->json([

                    'status' => 'error',

                    'message' => 'AI Flask gagal merespon',

                    'detail' => $response->body()

                ], 500);
            }


            $data = $response->json();


            // =====================================
            // SIMPAN KE DATABASE
            // =====================================
            ForecastKategori::create([

                'id_cabang' => $idCabangAktif,

                'id_kategori' => $kategori->id_kategori,

                'tahun' => date('Y'),

                'bulan' => $request->bulan,

                'minggu' => $request->minggu,

                'musim' => $request->musim,

                'hasil_prediksi' => round(
                    $data['prediksi_terjual'],
                    2
                ),

                'nilai_mape' => null

            ]);


            return response()->json([

                'status' => 'success',

                'kategori' =>
                    $kategori->nama_kategori,

                'bulan' =>
                    $request->bulan,

                'minggu_lokal' =>
                    $request->minggu,

                'minggu_global' =>
                    $mingguGlobal,

                'musim' =>
                    $request->musim,

                'prediksi' => round(
                    $data['prediksi_terjual'],
                    2
                )

            ]);


        } catch (\Exception $e) {

            return response()->json([

                'status' => 'error',

                'message' => $e->getMessage()

            ], 500);

        }

    }






    


public function updateModel()
{
    try {

        // =====================================================
        // 1. AGREGASI DATA PENJUALAN (LAMBA + BARU)
        // =====================================================
        $data = DB::table('detail_penjualan')
            ->join('penjualan', 'penjualan.id_penjualan', '=', 'detail_penjualan.id_penjualan')
            ->join('produk', 'produk.id_produk', '=', 'detail_penjualan.id_produk')
            ->join('kategori_produk', 'kategori_produk.id_kategori', '=', 'produk.id_kategori')
            ->selectRaw('
                YEAR(penjualan.tgl_penjualan) as tahun,
                MONTH(penjualan.tgl_penjualan) as bulan,
                WEEK(penjualan.tgl_penjualan, 1) as minggu,
                kategori_produk.nama_kategori as kategori,
                SUM(detail_penjualan.jumlah) as terjual
            ')
            ->groupBy(
                'tahun',
                'bulan',
                'minggu',
                'kategori_produk.nama_kategori'
            )
            ->get();

        // =====================================================
        // 2. UPSERT KE dataset_training (ANTI DUPLIKAT)
        // =====================================================
        $insertData = $data->map(function ($item) {
            return [
                'tahun' => $item->tahun,
                'bulan' => $item->bulan,
                'minggu' => $item->minggu,
                'kategori' => $item->kategori,
                'terjual' => $item->terjual,
                'updated_at' => now(),
                'created_at' => now(),
            ];
        })->toArray();

        DB::table('dataset_training')->upsert(
            $insertData,
            ['tahun', 'bulan', 'minggu', 'kategori'],
            ['terjual', 'updated_at']
        );

        // =====================================================
        // 3. HITUNG TOTAL DATA TRAINING
        // =====================================================
        $totalData = DB::table('dataset_training')->count();

        // =====================================================
        // 4. KIRIM KE FLASK UNTUK RETRAIN MODEL
        // =====================================================
        $response = Http::timeout(120)->post(
            'http://127.0.0.1:5000/retrain'
        );

        if (!$response->successful()) {
            return back()->with('error', 'Gagal update model AI dari Flask');
        }

        $dataResponse = $response->json();

        // =====================================================
        // 5. SIMPAN RIWAYAT TRAINING MODEL
        // =====================================================
        // RiwayatModel::create([
        //     'tanggal_update' => now(),
        //     'total_data' => $totalData,
        //     'mape_model_lama' => $dataResponse['mape_model_lama'] ?? null,
        //     'mape_model_baru' => $dataResponse['evaluasi']['MAPE'] ?? null,
        //     'model_digunakan' => 'model_baru',
        //     'keterangan' => 'Auto agregasi + retrain model dari transaksi penjualan'
        // ]);

        return back()->with('success', 'Model berhasil diperbarui & dataset diupdate');

    } catch (\Exception $e) {

        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}
}