<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Cabang extends Model
{
    use SoftDeletes;

    protected $table = 'cabang';
    protected $primaryKey = 'id_cabang';

    protected $fillable = [
        'nama_cabang',
        'alamat',
        'no_telp'
    ];

    // relasi ke user
    public function users()
    {
        return $this->hasMany(User::class, 'id_cabang');
    }

    // otomatis sinkron user saat cabang dinonaktifkan / diaktifkan
    protected static function booted()
    {
        // saat cabang di-soft delete
        static::deleting(function ($cabang) {
            if ($cabang->isForceDeleting()) {
                return;
            }

            $cabang->users()->update([
                'is_active' => 0
            ]);
        });

        // saat cabang direstore
        static::restoring(function ($cabang) {
            $cabang->users()->update([
                'is_active' => 1
            ]);
        });
    }
}