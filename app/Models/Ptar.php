<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ptar extends Model
{
    use SoftDeletes;

    protected $table = 'dsh_ptars';
    protected $primaryKey = 'id_ptar';
    public $timestamps = false; 

    protected $dates = ['deleted_at', 'fecha_creacion']; 

    protected $fillable = [
        'codigo_dsh',
        'nombre_ptar',
        'estado',
        'id_tipo_ptar',
        'TITU_ID',
        'id_municipio', // OJO: Este campo ahora guarda el ID del DISTRITO
        'latitud',
        'longitud',
        'direccion_fisica',
        'calidad_representante',
        'id_proyecto_sea',
        'fecha_creacion'
    ];

    // Relación con Titular
    public function titular()
    {
        return $this->belongsTo(Titular::class, 'TITU_ID', 'TITU_ID');
    }

    // Relación con el Detalle Técnico
    public function detalle()
    {
        return $this->hasOne(PtarDetalle::class, 'id_ptar', 'id_ptar');
    }

    // --- JERARQUÍA TERRITORIAL ---

    // 1. Relación con Distrito (El campo id_municipio en PTAR es la FK hacia cod_distrito)
     public function distrito()
    {
        // Ajustado para usar la tabla 'distrito' y su PK 'DIST_ID'
        return $this->belongsTo(\App\Models\Distrito::class, 'id_municipio', 'DIST_ID');
    }

    // Relación opcional para mostrar datos del proyecto en el index/show
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto_sea', 'PROY_ID');
    }
}