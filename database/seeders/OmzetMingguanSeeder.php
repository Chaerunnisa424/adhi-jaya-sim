<?php

namespace Database\Seeders;

use App\Models\OmzetMingguan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OmzetMingguanSeeder extends Seeder
{
    /**
     * Data historis 26 minggu (Mei-25 s.d. Juli-26), identik dengan
     * `rows` di script Python peramalan omzet (Model B).
     *
     * Format tiap baris: [t, bulan_label, tanggal_mulai, tanggal_selesai, omzet]
     */
    public function run(): void
    {
        $rows = [
            [1, 'Mei-25', '2025-05-30', '2025-05-31', 3785000],
            [2, 'Juni-25', '2025-06-01', '2025-06-07', 15140000],
            [3, 'Juni-25', '2025-06-08', '2025-06-14', 10039000],
            [4, 'Juni-25', '2025-06-15', '2025-06-21', 8472000],
            [5, 'Juni-25', '2025-06-22', '2025-06-28', 6319000],
            [6, 'Juni-25', '2025-06-29', '2025-06-30', 2465000],
            [7, 'Juli-25', '2025-07-01', '2025-07-07', 10382000],
            [8, 'Juli-25', '2025-07-08', '2025-07-14', 9032000],
            [9, 'Juli-25', '2025-07-15', '2025-07-21', 16802000],
            [10, 'Juli-25', '2025-07-22', '2025-07-28', 15020000],
            [11, 'Juli-25', '2025-07-29', '2025-07-31', 5519000],
            [12, 'Agustus-25', '2025-08-01', '2025-08-05', 12761000],
            [13, 'Apr-26', '2026-04-27', '2026-04-30', 8250000],
            [14, 'Mei-26', '2026-05-01', '2026-05-07', 16200000],
            [15, 'Mei-26', '2026-05-08', '2026-05-14', 11050000],
            [16, 'Mei-26', '2026-05-15', '2026-05-21', 9600000],
            [17, 'Mei-26', '2026-05-22', '2026-05-28', 13450000],
            [18, 'Mei-26', '2026-05-29', '2026-05-31', 5500000],
            [19, 'Juni-26', '2026-06-01', '2026-06-07', 11750000],
            [20, 'Juni-26', '2026-06-08', '2026-06-14', 10150000],
            [21, 'Juni-26', '2026-06-15', '2026-06-21', 18350000],
            [22, 'Juni-26', '2026-06-22', '2026-06-28', 16900000],
            [23, 'Juni-26', '2026-06-29', '2026-06-30', 4750000],
            [24, 'Juli-26', '2026-07-01', '2026-07-07', 14600000],
            [25, 'Juli-26', '2026-07-08', '2026-07-14', 16400000],
            [26, 'Juli-26', '2026-07-15', '2026-07-18', 9300000],
        ];

        $tanggalObservasiPertama = Carbon::parse($rows[0][2]);

        // Hapus dulu supaya seeder aman dijalankan ulang (idempotent)
        OmzetMingguan::truncate();

        foreach ($rows as [$t, $bulanLabel, $mulai, $selesai, $omzet]) {
            $tanggalMulai = Carbon::parse($mulai);
            $tanggalSelesai = Carbon::parse($selesai);

            $nHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
            $omzetNormalisasi = (int) round($omzet * 7 / $nHari);
            $hariKe = $tanggalObservasiPertama->diffInDays($tanggalMulai);
            $periode = $t >= 13 ? 1 : 0;

            OmzetMingguan::create([
                't' => $t,
                'bulan_label' => $bulanLabel,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'omzet' => $omzet,
                'omzet_normalisasi' => $omzetNormalisasi,
                'hari_ke' => $hariKe,
                'periode' => $periode,
            ]);
        }
    }
}
