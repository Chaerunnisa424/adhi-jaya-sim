<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriProduk;
use App\Models\Cabang;

class ForecastKategori extends Model
{
    use HasFactory;

    protected $table = 'forecast_kategori';

    protected $primaryKey = 'id_forecast_kategori';

    protected $keyType = 'int';

    public $incrementing = true;

    public $timestamps = false;


    /**
     * FIELD YANG BOLEH DISIMPAN
     */
    protected $fillable = [

        'id_cabang',

        'id_kategori',

        'tahun',

        'bulan',

        'minggu',

        'musim',

        'hasil_prediksi',

        'nilai_mape'

    ];


    /**
     * RELASI KE KATEGORI PRODUK
     */
    public function kategori()
    {
        return $this->belongsTo(
            KategoriProduk::class,
            'id_kategori'
        );
    }


    /**
     * RELASI KE CABANG
     */
    public function cabang()
    {
        return $this->belongsTo(
            Cabang::class,
            'id_cabang',
            'id_cabang'
        );
    }
}