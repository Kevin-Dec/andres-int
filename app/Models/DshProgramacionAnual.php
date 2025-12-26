<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshProgramacionAnual extends Model
{
    // 1. Nombre de la tabla en la base de datos
    protected $table = 'dsh_programaciones_anuales';

    // 2. Llave primaria de la tabla
    protected $primaryKey = 'id_programacion';

    // 3. Laravel no manejará 'created_at' y 'updated_at' para esta tabla
    public $timestamps = false;

    // 4. Campos que se pueden llenar masivamente (con create() o update())
    protected $fillable = [
        'id_ptar',
        'anio',
        'caudal_operativo',
        'produccion_lodos',
        'estado',
        'fecha_presentacion',
        'observaciones_tecnicas',
        'id_revisor'
    ];

    /**
     * RELACIONES ELOQUENT
     */

    // Relación Inversa: Una programación pertenece a una PTAR.
    public function ptar()
    {
        return $this->belongsTo(Ptar::class, 'id_ptar');
    }

    // Relación: Una programación tiene muchos eventos de muestreo.
    public function eventos()
    {
        return $this->hasMany(DshEventoMuestreo::class, 'id_programacion');
    }
}