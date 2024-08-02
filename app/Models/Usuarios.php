<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class Usuarios extends Authenticable
{
    use HasFactory, Notifiable;
    protected $table = 'usuario';
    protected $primaryKey = 'USUA_ID';
    protected $hidden = [
        'USUA_PASS',
    ];

    protected $guarded = [];

    public function perfiles(){
        return $this->hasOne(Perfiles::class, 'PERF_ID');
    }
}
