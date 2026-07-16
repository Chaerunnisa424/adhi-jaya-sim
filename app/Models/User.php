<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public $timestamps = true; // karena ada created_at

    protected $fillable = [
        'username',
        'email',
        'password',
        'nama_lengkap',
        'role',
        'id_cabang',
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

    
}