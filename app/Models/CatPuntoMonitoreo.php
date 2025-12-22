<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatPuntoMonitoreo extends Model
{
    use HasFactory;

    protected $table = 'cat_puntos_monitoreo';
    protected $primaryKey = 'id_tipo_punto';
    public $timestamps = false;

    protected $fillable = [
        'codigo',          // PTAR_ENT, PTAR_SAL, etc.
        'nombre',
        'descripcion',
        'categoria',       // AGUA_RESIDUAL, LODO, MEDIO_RECEPTOR
        'id_matriz'
    ];

    // Relación con Matriz Ambiental (cat_matrices_ambientales)
    // Opcional: si necesitas acceder a $punto->matriz->nombre
    public function matriz()
    {
        return $this->belongsTo(CatMatrizAmbiental::class, 'id_matriz', 'id_matriz');
    }

    // Relación inversa: Un tipo de punto se usa en muchos eventos
    public function eventos()
    {
        return $this->hasMany(EventoMuestreo::class, 'id_tipo_punto', 'id_tipo_punto');
    }
}