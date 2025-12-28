<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// IMPORTANTE: Usamos tu modelo CatParametro
use App\Models\CatParametro; 

class DshEventoDetalle extends Model
{
    protected $table = 'dsh_detalles_parametros';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_evento',
        'id_parametro',
        'valor_reportado',
        'cumple_norma'
    ];

    public function evento()
    {
        return $this->belongsTo(DshEventoMuestreo::class, 'id_evento');
    }

    public function parametro()
    {
        // CORRECCIÓN FINAL:
        // Apuntamos a CatParametro, que es el que tiene la tabla 'cat_parametros' y la PK 'id_parametro'
        return $this->belongsTo(CatParametro::class, 'id_parametro', 'id_parametro');
    }
}