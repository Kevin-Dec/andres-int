<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatParametro extends Model
{
    use HasFactory;

    protected $table = 'cat_parametros';
    protected $primaryKey = 'id_parametro';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'tipo',        // BASICO, ESPECIFICO, TRAZA, CAMPO
        'id_unidad'
    ];

   public function reglasReuso() {
    // Eager load 'tipoReuso' para tener el nombre disponible en el JS
    return $this->hasMany(CatReglaReuso::class, 'id_parametro')->with('tipoReuso');
}
   
    // Relación con Unidad de Medida (mg/L, °C, etc.)
    // Asumiendo que crearás CatUnidadMedida si lo necesitas mostrar
    public function unidad()
    {
        return $this->belongsTo(CatUnidadMedida::class, 'id_unidad', 'id_unidad');
    }

    /**
     * Relación Muchos a Muchos con Eventos de Muestreo.
     * Esta es la inversa de la relación definida en EventoMuestreo.
     */
    public function eventos()
    {
        return $this->belongsToMany(
            EventoMuestreo::class,
            'dsh_detalles_parametros',
            'id_parametro',
            'id_evento'
        );
    }

    
    
    /**
     * Relación con las Reglas Sectoriales.
     * Permite saber a qué industrias aplica este parámetro.
     */
    public function reglasSectoriales()
    {
        // Se conecta con el modelo CatReglaSectorial usando 'id_parametro'
        return $this->hasMany(CatReglaSectorial::class, 'id_parametro', 'id_parametro');
    }

    /**
    * Relación con Límites Normativos.
     * Útil para saber cuál es el límite permitido de este parámetro.
     */


    public function limites()
    {
        return $this->hasMany(CatLimiteNormativo::class, 'id_parametro', 'id_parametro');
    }

    public function configuraciones() {
    return $this->hasMany(CatConfiguracionMuestreo::class, 'id_parametro', 'id_parametro');
}
}