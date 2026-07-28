<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public $timestamps = true;

    protected $fillable = [
        'username',
        'password',
        'email',
        'no_telp',
        'nama_lengkap',
        'role',
        'id_cabang',
        'id_supplier',
    ];

    protected $hidden = [
        'password',
    ];

    protected $dates = [
        'created_at',
        'deleted_at',
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function supplierData()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }
}