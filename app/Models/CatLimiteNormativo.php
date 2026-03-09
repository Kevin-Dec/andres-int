<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatLimiteNormativo extends Model 
{
    protected $table = 'cat_limites_normativos';
    protected $primaryKey = 'id_limite';
    public $timestamps = false;
    
    // 1. AÑADIMOS LAS NUEVAS COLUMNAS AL FILLABLE PARA PERMITIR GUARDARLAS
    protected $fillable = [
        'id_parametro', 
        'etiqueta_normativa', 
        'criterio', 
        'limite_min', 
        'limite_max',
        'id_matriz',
        'id_destino',
        'id_tipo_ptar',
        'id_sector',
        'id_tipo_reuso'
    ];

    // 2. CREAMOS LA RELACIÓN CON EL SECTOR (Para mostrar el nombre en la tabla)
    public function sector()
    {
        return $this->belongsTo(CatSectorIndustrial::class, 'id_sector', 'id_sector');
    }

    // 3. CREAMOS LA RELACIÓN CON REÚSO (Por si el límite aplica a un reúso específico)
    public function tipoReuso()
    {
        return $this->belongsTo(CatTipoReuso::class, 'id_tipo_reuso', 'id_tipo_reuso');
    }
}