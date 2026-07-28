<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peramalan_omzet_logs', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_mulai');
            $table->unsignedInteger('hari_ke');
            $table->unsignedTinyInteger('periode');
            $table->unsignedBigInteger('hasil_prediksi');
            $table->unsignedSmallInteger('jumlah_data_training'); // n data yang dipakai saat fit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peramalan_omzet_logs');
    }
};
