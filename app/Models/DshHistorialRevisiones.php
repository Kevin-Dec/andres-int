<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshHistorialRevisiones extends Model
{
    // 1. Definir nombre exacto de la tabla (Evita que Laravel busque 'dsh_historial_revisiones_s')
    protected $table = 'dsh_historial_revisiones';

    // 2. Definir Llave Primaria (Laravel por defecto busca 'id')
    protected $primaryKey = 'id_historial';

    // 3. Permitir asignación masiva en estos campos
    protected $fillable = [
        'id_programacion',
        'id_usuario',
        'accion',                   // Ej: ENVIADO, APROBADO, OBSERVADO
        'observacion_texto',        // El comentario del técnico
        'snapshot_inconsistencias', // JSON con errores (si aplica)
        'numero_revision',
        'created_at',
        'updated_at'
    ];

    // 4. Convertir datos automáticamente (Casting)
    // Esto hace que 'snapshot_inconsistencias' se lea como Array en vez de String JSON
    protected $casts = [
        'snapshot_inconsistencias' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // --- RELACIONES (Opcionales, pero recomendadas) ---

    /**
     * Relación inversa: Este historial pertenece a una Programación Anual.
     */
    public function programacion()
    {
        return $this->belongsTo(DshProgramacionAnual::class, 'id_programacion', 'id_programacion');
    }

    /**
     * Relación: Este historial fue creado por un Usuario.
     * Ajusta el modelo 'Usuario' según como se llame en tu sistema (User, Usuario, etc.)
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'USUA_ID');
    }
}