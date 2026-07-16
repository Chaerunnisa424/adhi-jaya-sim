<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailReturPembelian extends Model
{
    protected $table = 'detail_retur_pembelian';
    protected $primaryKey = 'id_detail_retur';

    protected $fillable = [
        'id_retur',
        'id_produk',
        'jumlah',
        'harga',
        'subtotal'
    ];

    // 🔥 Relasi ke retur
    public function retur()
    {
        return $this->belongsTo(ReturPembelian::class, 'id_retur', 'id_retur');
    }

    // 🔥 Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}