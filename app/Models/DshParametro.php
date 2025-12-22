<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DshParametro extends Model
{
    // Apuntamos a la tabla específica del módulo DSH
    protected $table = 'cat_parametros'; 
    protected $primaryKey = 'id_parametro';
    public $timestamps = false;

    protected $fillable = ['nombre', 'tipo', 'id_unidad'];

    public function unidad()
    {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad', 'id_unidad');
    }

    public function configuraciones()
    {
        return $this->hasMany(ConfiguracionMuestreo::class, 'id_parametro', 'id_parametro');
    }
}