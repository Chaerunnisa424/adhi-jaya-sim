<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForecastPenjualan extends Model
{
    protected $table = 'forecast_penjualan';
    protected $primaryKey = 'id_forecast';
    public $timestamps = false;

    protected $fillable = [
        'id_produk',
        'periode_prediksi',
        'musim_tanam',
        'hasil_prediksi',
        'realisasi',
        'mape',
        'created_at'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
