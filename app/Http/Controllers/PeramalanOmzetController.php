<?php

namespace App\Http\Controllers;

use App\Models\PeramalanOmzetLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PeramalanOmzetController extends Controller
{
    /**
     * Dihitung dari 26 data mingguan (Mei-25 s.d. Juli-26).
     */
    private const INTERCEPT = 10234694.676051741;
    private const KOEF_HARI_KE = 56320.99433613699;
    private const KOEF_PERIODE = -16962695.858450044;

    
    private const TANGGAL_OBSERVASI_PERTAMA = '2025-05-30';

    public function index(): View
    {
        $forecast = PeramalanOmzetLog::latest()->get();

        return view('superadmin.peramalan-omzet', compact('forecast'));
    }

    public function predict(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
        ]);

        $tanggalObservasiPertama = Carbon::parse(self::TANGGAL_OBSERVASI_PERTAMA);
        $tanggalMulaiBaru = Carbon::parse($validated['tanggal_mulai']);


        $hariKeBaru = $tanggalObservasiPertama->diffInDays($tanggalMulaiBaru, false);
        // $hariKeBaru = $tanggalObservasiPertama->diffInDays($tanggalMulaiBaru);
        $periodeBaru = $tanggalMulaiBaru->year >= 2026 ? 1 : 0;

        $prediksi = self::INTERCEPT
            + (self::KOEF_HARI_KE * $hariKeBaru)
            + (self::KOEF_PERIODE * $periodeBaru);
            

        // Hasil $prediksi = 10234694.68 + (56320.99 × 14) + (-16962695.86 × 0)
        //                 = 11023188.54

        $prediksi = max(0, round($prediksi)); // omzet tidak mungkin negatif

        $log = PeramalanOmzetLog::create([
            'tanggal_mulai' => $tanggalMulaiBaru,
            'hari_ke' => $hariKeBaru,
            'periode' => $periodeBaru,
            'hasil_prediksi' => $prediksi,
            'jumlah_data_training' => 26, // tetap, karena persamaan statis dari 26 data Colab
        ]);

        return response()->json([
            'status' => 'success',
            'prediksi_omzet' => $prediksi,
            'hari_ke' => $hariKeBaru,
            'periode' => $periodeBaru,
            'log_id' => $log->id,
        ]);
    }
}