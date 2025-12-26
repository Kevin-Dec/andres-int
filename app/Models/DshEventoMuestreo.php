<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshEventoMuestreo extends Model
{
    // 1. Nombre de la tabla
    protected $table = 'dsh_eventos_muestreo';

    // 2. Llave primaria
    protected $primaryKey = 'id_evento';

    // 3. Desactivar timestamps automáticos de Laravel
    public $timestamps = false;

    // 4. Campos que se pueden guardar masivamente
    protected $fillable = [
        'id_programacion',
        'id_tipo_punto',
        'id_laboratorio',
        'fecha_hora_programada',
        'tipo_muestra',
        'es_voluntario',
        'justificacion'
    ];
    
    // 5. Especificar que la fecha es un objeto Carbon (opcional pero bueno)
    protected $dates = [
        'fecha_hora_programada'
    ];

    /**
     * RELACIONES ELOQUENT
     */

    // Un evento pertenece a una programación anual
    public function programacion()
    {
        return $this->belongsTo(DshProgramacionAnual::class, 'id_programacion');
    }

    // Un evento tiene un punto de monitoreo (Entrada, Salida, etc.)
    public function punto()
    {
        // Asumiendo que el modelo se llama CatPuntoMonitoreo y está en App\Models
        return $this->belongsTo(CatPuntoMonitoreo::class, 'id_tipo_punto');
    }

    // Un evento es analizado por un laboratorio
    public function laboratorio()
    {
        // Asumiendo que el modelo se llama CatLaboratorio y está en App\Models
        return $this->belongsTo(CatLaboratorio::class, 'id_laboratorio');
    }

    // Un evento tiene muchos parámetros (Relación Muchos a Muchos)
    public function detalles()
    {
        // Esto permite acceder a los parámetros a través de la tabla pivote 'dsh_detalles_parametros'
        return $this->belongsToMany(CatParametro::class, 'dsh_detalles_parametros', 'id_evento', 'id_parametro');
    }
}