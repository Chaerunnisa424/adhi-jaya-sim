<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'module',
        'activity',
        'description',
        'reference_id',
        'reference_type',
        'id_cabang',
        'ip_address',
    ];

    public $timestamps = false; 
}