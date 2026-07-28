<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('omzet_mingguans', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('t');              // urutan minggu ke-t (opsional, buat referensi)
            $table->string('bulan_label')->nullable();       // label seperti 'Juni-25' (opsional, buat referensi)
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedBigInteger('omzet');              // omzet mentah (sebelum normalisasi)
            $table->unsignedBigInteger('omzet_normalisasi');  // sudah disetarakan ke 7 hari
            $table->unsignedInteger('hari_ke');               // jarak hari dari observasi pertama
            $table->unsignedTinyInteger('periode');           // 0 = 2025, 1 = 2026
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('omzet_mingguans');
    }
};
