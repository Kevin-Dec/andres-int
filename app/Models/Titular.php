<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Titular extends Model
{
    protected $table = 'titular';
    protected $primaryKey = 'TITU_ID'; 
    public $timestamps = false; 

    protected $fillable = [
        'TITU_NOMBRE',
        'TITU_NIT',
        'TITU_DUI',
        'TITU_DIRECCION',
        'TITU_CORREO',
        'TIPE_ID',
        'TITU_PRESTADOR'
    ];

    /**
     * ESTA ES LA RELACIÓN QUE TE FALTABA.
     * Conecta la tabla 'titular' con 'titular_datos'
     */
    public function datos()
    {
        // hasMany(ModeloDestino, ClaveForanea, LlaveLocal)
        return $this->hasMany(titular_datos::class, 'TITU_ID', 'TITU_ID');
    }
}