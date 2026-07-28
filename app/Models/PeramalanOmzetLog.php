<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeramalanOmzetLog extends Model
{
    protected $fillable = [
        'tanggal_mulai',
        'hari_ke',
        'periode',
        'hasil_prediksi',
        'jumlah_data_training',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];
}
