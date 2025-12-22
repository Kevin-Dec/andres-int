<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventoMuestreo extends Model
{
    use HasFactory;

    protected $table = 'dsh_eventos_muestreo';
    protected $primaryKey = 'id_evento';
    public $timestamps = false;

    protected $fillable = [
        'id_programacion',
        'id_tipo_punto',
        'id_laboratorio',
        'fecha_hora_programada',
        'tipo_muestra',     // ENUM: SIMPLE, COMPUESTO
        'es_voluntario',    // tinyint
        'justificacion'
    ];

    // Convertimos datos nativos de BD a tipos útiles de Laravel
    protected $casts = [
        'fecha_hora_programada' => 'datetime',
        'es_voluntario' => 'boolean'
    ];

    /**
     * Relación: Pertenece a una Programación Anual
     */
    public function programacion()
    {
        return $this->belongsTo(ProgramacionAnual::class, 'id_programacion', 'id_programacion');
    }

    /**
     * Relación: Pertenece a un Laboratorio (cat_laboratorios)
     * NOTA: Necesitarás crear el modelo 'CatLaboratorio' eventualmente.
     */
    public function laboratorio()
    {
        // Asumiendo que crearás el modelo CatLaboratorio
        return $this->belongsTo(CatLaboratorio::class, 'id_laboratorio', 'id_laboratorio');
    }

    /**
     * Relación: Pertenece a un Punto de Monitoreo (cat_puntos_monitoreo)
     * (Entrada, Salida, Río Arriba, etc.)
     * NOTA: Necesitarás crear el modelo 'CatPuntoMonitoreo' eventualmente.
     */
    public function puntoMonitoreo()
    {
        // Asumiendo que crearás el modelo CatPuntoMonitoreo
        return $this->belongsTo(CatPuntoMonitoreo::class, 'id_tipo_punto', 'id_tipo_punto');
    }

    /**
     * Relación Muchos a Muchos: Parámetros a medir en este evento.
     * Utiliza la tabla 'dsh_detalles_parametros' como pivote.
     */
    public function parametros()
    {
        // Asumiendo que crearás el modelo CatParametro
        return $this->belongsToMany(
            CatParametro::class,
            'dsh_detalles_parametros', // Tabla intermedia definida en tu SQL
            'id_evento',               // FK de este modelo
            'id_parametro'             // FK del otro modelo
        )->withPivot('id_detalle');    // Para poder acceder al ID único del detalle si es necesario
    }
}