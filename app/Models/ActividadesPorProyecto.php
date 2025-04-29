<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadesPorProyecto extends Model {
    use HasFactory;
    protected $table = 'tabla_actividades_por_proyecto';
    protected $primaryKey = 'ID_ACTIVIDAD_POR_PROYECTO';
    public $timestamps = false;

    protected $fillable = [
        'PROY_ID',
        'ID_SUB_ACTIVIDAD',
        'ACTIVO'
    ];
}
