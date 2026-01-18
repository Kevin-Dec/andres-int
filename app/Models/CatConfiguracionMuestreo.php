<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatConfiguracionMuestreo extends Model
{
    protected $table = 'cat_configuracion_muestreo';
    protected $primaryKey = 'id_config';
    public $timestamps = false;
    
    protected $fillable = ['id_parametro', 'punto_monitoreo', 'aplicacion_ptar', 'es_obligatorio'];

    // ▼▼▼ ESTA ES LA FUNCIÓN QUE TE FALTA ▼▼▼
    public function parametro()
    {
        return $this->belongsTo(CatParametro::class, 'id_parametro', 'id_parametro');
    }
}