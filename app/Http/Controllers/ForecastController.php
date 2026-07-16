<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Produk;
use App\Models\ForecastPenjualan;

class ForecastController extends Controller
{
    public function index()
    {
        return view('superadmin.analisis-permintaan', [
            // hanya tampilkan produk yang didukung model
            'produkList' => Produk::whereIn(
                'nama_produk',
                config('forecasting.supported_products')
            )->get(),

            'forecast' => ForecastPenjualan::with('produk')
                        ->latest()
                        ->get()
        ]);
    }

    public function predict(Request $request)
{
    $request->validate([
        'produk' => 'required|string',
        'bulan' => 'required|integer|min:1|max:12',
        'tahun' => 'required|integer',
        'musim_tanam' => 'required|string'
    ]);

    $supportedProducts = config('forecasting.supported_products');

    $produk = Produk::whereIn('nama_produk', $supportedProducts)
                    ->where('nama_produk', $request->produk)
                    ->firstOrFail();

    $response = Http::post('http://127.0.0.1:5000/predict', [
        'nama_produk' => $produk->nama_produk,
        'bulan' => (int) $request->bulan,
        'tahun' => (int) $request->tahun,
        'musim' => $request->musim_tanam
    ]);

    if (!$response->successful()) {
        return response()->json([
            'error' => 'Layanan peramalan tidak tersedia'
        ], 503);
    }

    $data = $response->json();

    $periodePrediksi = date(
        'F Y',
        mktime(0, 0, 0, $request->bulan, 1, $request->tahun)
    );

    ForecastPenjualan::create([
        'id_produk' => $produk->id_produk,
        'periode_prediksi' => $periodePrediksi,
        'musim_tanam' => $request->musim_tanam,
        'hasil_prediksi' => $data['prediksi'],
        'realisasi' => null,
        'mape' => null,
        'created_at' => now()
    ]);

    return response()->json(['success' => true]);
}
}
