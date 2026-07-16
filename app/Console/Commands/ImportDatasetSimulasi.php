<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportDatasetSimulasi extends Command
{
    protected $signature = 'import:dataset-simulasi';
    protected $description = 'Import dataset simulasi CSV ke database';

    public function handle()
    {
        $filePath = storage_path('app/datasets/dataset_simulasi.csv');

        if (!file_exists($filePath)) {
            $this->error("File CSV tidak ditemukan!");
            return;
        }

        $file = fopen($filePath, 'r');

        $header = fgetcsv($file); // skip header

        $inserted = 0;

        while (($row = fgetcsv($file)) !== false) {

            DB::table('dataset_training')->insert([
                'tahun'    => $row[0],
                'minggu'   => $row[1],
                'bulan'    => $row[2],
                'musim'    => $row[3],
                'kategori' => $row[4],
                'terjual'  => $row[5],
                'created_at' => now(),
            ]);

            $inserted++;
        }

        fclose($file);

        $this->info("Import selesai! Total: $inserted baris");
    }
}