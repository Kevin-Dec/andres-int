<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshProgramacionAnual extends Model
{
    protected $table = 'dsh_programaciones_anuales';
    protected $primaryKey = 'id_programacion';
    
    // Tu tabla no tiene 'created_at' ni 'updated_at' estándar de Laravel
    public $timestamps = false; 

    protected $fillable = [
        'id_ptar',
        'anio',
        'caudal_operativo',
        'produccion_lodos',
        'realiza_reuso_lodos',    // Nuevo campo detectado en tu SQL
        'estado',
        'fecha_presentacion',
        'observaciones_tecnicas',
        'justificacion_usuario',  // Nuevo campo detectado
        'reporte_validacion',     // Nuevo campo JSON detectado
        'id_revisor',
        // 'fecha_actualizacion' se llena automático por la BD (ON UPDATE CURRENT_TIMESTAMP)
    ];

    /**
     * Conversión automática de tipos de datos
     */
    protected $casts = [
        'realiza_reuso_lodos' => 'boolean',
        'reporte_validacion'  => 'array', // Laravel convierte el JSON a Array automáticamente
        'fecha_presentacion'  => 'datetime',
        'fecha_actualizacion' => 'datetime',
    ];

    /**
     * RELACIONES
     */
    public function ptar()
    {
        return $this->belongsTo(Ptar::class, 'id_ptar', 'id_ptar');
    }

    public function eventos()
    {
        return $this->hasMany(DshEventoMuestreo::class, 'id_programacion', 'id_programacion');
    }

    // Basado en la imagen anterior (tabla pivote dsh_programacion_destinos)
    public function destinos()
    {
        return $this->belongsToMany(
            CatDestinoEfluente::class, 
            'dsh_programacion_destinos', 
            'id_programacion', 
            'id_destino'
        );
    }

    public function historial()
{
    return $this->hasMany(DshHistorialRevisiones::class, 'id_programacion', 'id_programacion');
}

public function revisor()
    {
        return $this->belongsTo(Tecnicos::class, 'id_revisor', 'TECN_ID');
    }

}