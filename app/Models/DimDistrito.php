<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DimDistrito extends Model
{
    protected $table = 'dim_distrito';
    protected $primaryKey = 'cod_distrito';
    public $timestamps = false;

    // Relación: Un Distrito pertenece a un Municipio
    public function municipio()
    {
        // 'MUNI_ID' es la FK en dim_distrito y la PK en municipio_mtp
        return $this->belongsTo(Municipio::class, 'MUNI_ID', 'MUNI_ID');
    }
}