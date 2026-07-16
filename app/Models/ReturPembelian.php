<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturPembelian extends Model
{
    protected $table = 'retur_pembelian';
    protected $primaryKey = 'id_retur';

    protected $fillable = [
        'id_pembelian',
        'tanggal_retur',
        'total_retur',
        'keterangan',
        'id_cabang',
        'id_user',
        'status'
    ];

    /**
     * Relasi ke pembelian
     */
    public function pembelian()
    {
        return $this->belongsTo(
            Pembelian::class,
            'id_pembelian',
            'id_pembelian'
        );
    }

    /**
     * Relasi ke detail retur
     */
    public function detail()
    {
        return $this->hasMany(
            DetailReturPembelian::class,
            'id_retur',
            'id_retur'
        );
    }

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    /**
     * Relasi ke cabang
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