<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshEventoMuestreo extends Model
{
    protected $table = 'dsh_eventos_muestreo';
    protected $primaryKey = 'id_evento';
    public $timestamps = false;

    protected $fillable = [
        'id_programacion',
        'id_tipo_punto',
        'id_laboratorio',
        'otro_laboratorio',        // Nuevo campo
        'fecha_hora_programada',   // Nombre corregido según tu SQL
        'tipo_muestra',            // ENUM: SIMPLE, COMPUESTO, etc.
        'es_voluntario',
        'justificacion'
    ];

    protected $casts = [
        'fecha_hora_programada' => 'datetime',
        'es_voluntario'         => 'boolean',
    ];

    /**
     * RELACIONES
     */
    public function programacion()
    {
        return $this->belongsTo(DshProgramacionAnual::class, 'id_programacion', 'id_programacion');
    }

    public function punto()
    {
        return $this->belongsTo(CatPuntoMonitoreo::class, 'id_tipo_punto', 'id_tipo_punto');
    }

    public function laboratorio()
    {
        return $this->belongsTo(CatLaboratorio::class, 'id_laboratorio', 'id_laboratorio');
    }

    public function detalles()
    {
        return $this->hasMany(DshEventoDetalle::class, 'id_evento', 'id_evento');
    }
}