<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CatReglaReuso extends Model
{
    protected $table = 'cat_reglas_reuso';
    protected $primaryKey = 'id_regla_reuso';
    public $timestamps = false;
    protected $fillable = ['id_parametro', 'id_tipo_reuso', 'aplicacion_ptar'];

    public function tipoReuso()
    {
        return $this->belongsTo(CatTipoReuso::class, 'id_tipo_reuso', 'id_tipo_reuso');
    }

    // ▼▼▼ AGREGA ESTO ▼▼▼
    public function parametro()
    {
        return $this->belongsTo(CatParametro::class, 'id_parametro', 'id_parametro');
    }
}