<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public static function kirimPesan(string $nomorTujuan, string $pesan): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.fonnte.token'),
            ])->asForm()->post(config('services.fonnte.url'), [
                'target'  => self::formatNomor($nomorTujuan),
                'message' => $pesan,
            ]);

            $data = $response->json();

            // Selalu log body-nya, apapun hasilnya, biar ketahuan alasan gagal
            Log::info('Fonnte response', [
                'target'     => $nomorTujuan,
                'http_status'=> $response->status(),
                'body'       => $response->body(),
            ]);

            if (!$response->successful()) {
                Log::warning('Fonnte gagal kirim pesan (HTTP error)', [
                    'target'   => $nomorTujuan,
                    'response' => $response->body(),
                ]);
                return false;
            }

            $status = $data['status'] ?? false;

            if (!$status) {
                Log::warning('Fonnte menolak pesan (status false)', [
                    'target'   => $nomorTujuan,
                    'response' => $data,
                ]);
            }

            return $status;

        } catch (\Exception $e) {
            Log::error('Fonnte exception: ' . $e->getMessage());
            return false;
        }
    }

    private static function formatNomor(string $nomor): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return $nomor;
    }
}