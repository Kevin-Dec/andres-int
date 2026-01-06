<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticable
{
    use HasFactory, Notifiable;
    
    protected $table = 'usuario';
    protected $primaryKey = 'USUA_ID';
    
    // Al estar vacío, permite guardar en la nueva columna USUA_DOBLE_FACTOR sin configuraciones extra
    protected $guarded = []; 
    
    public $timestamps = false;
    
    protected $hidden = [
        'USUA_PASS',
    ];

    // AGREGAR ESTO: Convierte el 1 y 0 de la BD en true/false automáticamente
    protected $casts = [
        'USUA_DOBLE_FACTOR' => 'boolean',
    ];

    public function roles(){
        return $this->hasOne(Roles::class, 'ROL_ID', 'ROL_ID');
    }

    public function perfiles(){
        return $this->hasOne(Perfiles::class, 'PERF_ID');
    }

}