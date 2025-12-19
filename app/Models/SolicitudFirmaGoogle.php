<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudFirmaGoogle extends Model {
    use HasFactory;

    // Le dices a Laravel el nombre EXACTO de la tabla, respetando mayúsculas.
    // ¡SOLUCIONA EL ERROR "Table not found"!
    protected $table = 'SOLICITUD_FIRMA_GOOGLE'; 

    // Buena práctica para asegurar que Eloquent use la columna correcta como ID.
    protected $primaryKey = 'ID_SOLICITUD_FIRMA';

    // Le dices a Laravel que no intente gestionar las columnas created_at y updated_at.
    public $timestamps = false;

    // Le dices a Laravel qué campos son seguros para la asignación masiva.
    // ¡SOLUCIONA EL ERROR "MassAssignmentException"!
    protected $fillable = [
        'DOCU_ID',
        'ID_USUARIO_SOLICITANTE',
        'ID_TIPO_DOCUMENTO_GOOGLE',
        'NOMBRE_DOCUMENTO',
        'COMENTARIOS',
        'FECHA_CREACION',
        'TOTAL_FIRMANTES',
        'FIRMANTES_COMPLETADOS',
        'VALIDADO',
        'SOLICITUD_COMPLETADA',
        'ACTIVO',
    ];
}