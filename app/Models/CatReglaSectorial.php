<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CatReglaSectorial extends Model {
    protected $table = 'cat_reglas_sectoriales';
    protected $primaryKey = 'id_regla_sec';
    public $timestamps = false;
    protected $fillable = ['id_sector', 'id_parametro', 'aplicacion'];

    public function sector() {
        return $this->belongsTo(CatSectorIndustrial::class, 'id_sector', 'id_sector');
    }

    // ▼▼▼ AGREGA ESTO ▼▼▼
    public function parametro() {
        return $this->belongsTo(CatParametro::class, 'id_parametro', 'id_parametro');
    }
}