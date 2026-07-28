<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OmzetMingguan extends Model
{
    protected $fillable = [
        't',
        'bulan_label',
        'tanggal_mulai',
        'tanggal_selesai',
        'omzet',
        'omzet_normalisasi',
        'hari_ke',
        'periode',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}
