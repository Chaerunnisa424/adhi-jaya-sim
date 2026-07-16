<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian';

    protected $fillable = [
        'kode_transaksi',
        'tgl_pembelian',
        'id_supplier',
        'id_user',
        'id_cabang',
        'catatan',
        'total_bayar'
    ];

    // Relasi ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    // Relasi ke Detail Pembelian
    public function detail()
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian', 'id_pembelian');
    }
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }
    
    public function returPembelian()
{
    return $this->hasMany(
        ReturPembelian::class,
        'id_pembelian',
        'id_pembelian'
    );
}
    
}
