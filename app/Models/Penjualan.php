<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    protected $keyType = 'int';
    public $incrementing = true;

    public $timestamps = true;

    // ========================
    // MASS ASSIGNMENT
    // ========================
    protected $fillable = [
        'kode_transaksi',
        'tgl_penjualan',
        'id_user',
        'id_cabang',
        'metode_pembayaran',
        'total_bayar'
    ];

    // ========================
    // CASTING (BIAR RAPI)
    // ========================
    protected $casts = [
        'tgl_penjualan' => 'datetime',
        'total_bayar'   => 'decimal:2',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    // ========================
    // RELASI KE USER
    // ========================
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // ========================
    // RELASI KE DETAIL
    // ========================
    public function detailProduk()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    // ========================
    // RELASI KE CABANG
    // ========================
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }

    // ========================
    // ACCESSOR (FORMAT RUPIAH)
    // ========================
    protected function totalBayarRupiah(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp ' . number_format($this->total_bayar, 0, ',', '.')
        );
    }

    // ========================
    // MUTATOR (VALIDASI METODE)
    // ========================
    protected function metodePembayaran(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                $allowed = ['cash', 'transfer'];

                if (!in_array($value, $allowed)) {
                    throw new \InvalidArgumentException("Metode pembayaran tidak valid");
                }

                return strtolower($value);
            }
        );
    }
}