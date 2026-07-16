<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';
    protected $primaryKey = 'id_pengeluaran';
    public $timestamps = false;

    protected $fillable = [
        'tgl_pengeluaran',
        'kategori',
        'keterangan',
        'nominal',
        'id_cabang',
        'id_user'
    ];

    // ======================
    // RELASI USER
    // ======================
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // ======================
    // RELASI CABANG
    // ======================
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }
}