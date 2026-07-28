<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'barcode',
        'id_supplier',
        'id_kategori',
        'id_satuan',
        'harga_beli',
        'harga_jual',
    ];

    public function supplier()
    {
        return $this->belongsTo(
            Supplier::class,
            'id_supplier',
            'id_supplier'
        );
    }

    public function kategori()
    {
        return $this->belongsTo(
            KategoriProduk::class,
            'id_kategori',
            'id_kategori'
        );
    }

    // public function satuan()
    // {
    //     return $this->belongsTo(
    //         Satuan::class,
    //         'id_satuan',
    //         'id_satuan'
    //     );
    // }
}