<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatModel extends Model
{
    use HasFactory;

    protected $table = 'riwayat_model';

    protected $primaryKey = 'id_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'tanggal_update',
        'total_data',
        'mape_model_lama',
        'mape_model_baru',
        'model_digunakan',
        'keterangan'
    ];
}