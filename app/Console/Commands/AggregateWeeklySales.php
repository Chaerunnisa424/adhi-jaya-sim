<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AggregateWeeklySales extends Command
{
    protected $signature = 'app:aggregate-weekly-sales';
    protected $description = 'Aggregasi penjualan menjadi data training mingguan';

    public function handle()
    {
        $this->info("Memulai agregasi data penjualan...");

        // 1. ambil data transaksi
        $data = DB::table('penjualan as p')
            ->join('detail_penjualan as dp', 'p.id_penjualan', '=', 'dp.id_penjualan')
            ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')
            ->selectRaw("
                YEAR(p.tgl_penjualan) as tahun,
                MONTH(p.tgl_penjualan) as bulan,
                WEEK(p.tgl_penjualan, 1) as minggu,
                pr.nama_kategori as kategori,
                SUM(dp.jumlah) as terjual
            ")
            ->groupBy('tahun', 'bulan', 'minggu', 'kategori')
            ->get();

        $insertData = [];

        foreach ($data as $row) {

            // 2. tentukan musim otomatis
            $musim = in_array($row->bulan, [11,12,1,2,3,4])
                ? 'Hujan'
                : 'Kemarau';

            $insertData[] = [
                'tahun' => $row->tahun,
                'bulan' => $row->bulan,
                'minggu' => $row->minggu,
                'musim' => $musim,
                'kategori' => $row->kategori,
                'terjual' => $row->terjual,
                'created_at' => now()
            ];
        }

        // 3. optional: bersihkan data lama (biar tidak double)
        DB::table('dataset_training')->truncate();

        // 4. insert data baru
        DB::table('dataset_training')->insert($insertData);

        $this->info("Berhasil agregasi: " . count($insertData) . " baris data");
    }
}