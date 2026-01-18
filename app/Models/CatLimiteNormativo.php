<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CatLimiteNormativo extends Model {
    protected $table = 'cat_limites_normativos';
    protected $primaryKey = 'id_limite';
    public $timestamps = false;
    protected $fillable = ['id_parametro', 'etiqueta_normativa', 'criterio', 'limite_min', 'limite_max'];
}