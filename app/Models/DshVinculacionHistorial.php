<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshVinculacionHistorial extends Model
{
    protected $table = 'dsh_vinculacion_historial';
    protected $primaryKey = 'id_historial';
    public $timestamps = false;

    protected $fillable = [
        'id_ptar',
        'id_titular_solicitante',
        'fecha_solicitud',
        'fecha_resolucion',
        'estado_final',
        'observacion_rechazo',
        'visto_por_usuario'
    ];

    public function ptar() {
        return $this->belongsTo(DshPtar::class, 'id_ptar');
    }
}