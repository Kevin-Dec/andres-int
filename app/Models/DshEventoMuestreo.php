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
        'otro_laboratorio',
        'fecha_hora_programada',
        'tipo_muestra',
        'es_voluntario',
        'justificacion',
        // --- CAMPOS NUEVOS PARA AGENDA......-
        'id_tecnico_asignado',
        'google_event_id',
        'estado_asignacion'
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

    // --- NUEVA RELACIÓN. ---
    public function tecnico()
    {
        // Apuntamos al modelo "Tecnicos" (con S al final, como lo tienes definido)
        return $this->belongsTo(Tecnicos::class, 'id_tecnico_asignado', 'TECN_ID');
    }
}