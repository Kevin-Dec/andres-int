<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ptar extends Model
{
    use SoftDeletes;

    protected $table = 'dsh_ptars';
    protected $primaryKey = 'id_ptar';
    public $timestamps = false; 

    protected $dates = ['deleted_at', 'fecha_creacion']; 

    // Agrega los nuevos campos al fillable para que se puedan guardar
    protected $fillable = [
        'codigo_dsh', 'nombre_ptar', 'estado', 'id_tipo_ptar', 'TITU_ID', 'id_municipio',
        'latitud', 'longitud', 'direccion_fisica', 'calidad_representante', 'id_proyecto_sea',
        'fecha_creacion',
        
        // ▼▼ CAMPOS NUEVOS ▼▼
        'id_titular_gestiona',
        'estado_gestion'
    ];

    // Renombramos la relación 'titular' a 'titularLegal' para evitar confusión
    public function titularLegal()
    {
        return $this->belongsTo(Titular::class, 'TITU_ID', 'TITU_ID');
    }
    
    // Para mantener compatibilidad con código antiguo que use 'titular'
    public function titular()
    {
        return $this->titularLegal();
    }

    /**
     * Relación con el Titular que gestiona la planta (el solicitante).
     */
    public function gestor()
    {
        return $this->belongsTo(Titular::class, 'id_titular_gestiona', 'TITU_ID');
    }
    

    public function detalle()
    {
        // Asumiendo que tu modelo se llama PtarDetalle
        return $this->hasOne(PtarDetalle::class, 'id_ptar', 'id_ptar');
    }

    public function distrito()
    {
        return $this->belongsTo(\App\Models\Distrito::class, 'id_municipio', 'DIST_ID');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto_sea', 'PROY_ID');
    }

     /**
     * Relación con las Programaciones Anuales.
     */
    public function programaciones()
    {
        return $this->hasMany(DshProgramacionAnual::class, 'id_ptar', 'id_ptar');
    }
}
