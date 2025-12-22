<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramacionAnual extends Model
{
    use HasFactory;

    protected $table = 'dsh_programaciones_anuales';

    protected $primaryKey = 'id_programacion';

    // Configuración de Timestamps personalizada
    // Tu tabla tiene 'fecha_actualizacion' que actúa como updated_at
    // No tienes created_at, así que lo ponemos null.
    const CREATED_AT = null;
    const UPDATED_AT = 'fecha_actualizacion';

    protected $fillable = [
        'id_ptar',
        'anio',
        'caudal_operativo',
        'produccion_lodos',
        'estado',                  // BORRADOR, ENVIADO, OBSERVADO, APROBADO
        'fecha_presentacion',
        'observaciones_tecnicas',
        'id_revisor'               // ID del usuario administrador que revisa
    ];

    /**
     * Relación: Una programación pertenece a una PTAR.
     */
    public function ptar()
    {
        return $this->belongsTo(Ptar::class, 'id_ptar', 'id_ptar');
    }

    /**
     * Relación: Quién revisó esta programación (Usuario del sistema SEAINT).
     * Asumo que tu modelo de usuarios es 'User' o 'Usuario'. Ajusta según corresponda.
     */
    public function revisor()
    {
        // Ajusta 'User::class' si tu modelo de usuarios se llama diferente (ej: Usuario::class)
        return $this->belongsTo(\App\Models\User::class, 'id_revisor', 'id'); 
    }

    /**
     * Relación: Una programación tiene muchos Eventos de Muestreo.
     * (Necesitarás crear el modelo EventoMuestreo para la tabla dsh_eventos_muestreo)
     */
    public function eventos()
    {
        return $this->hasMany(EventoMuestreo::class, 'id_programacion', 'id_programacion');
    }
    
    // Scope (Filtro rápido) para obtener solo las enviadas pendientes de revisión
    public function scopePendientes($query)
    {
        return $query->where('estado', 'ENVIADO');
    }
}