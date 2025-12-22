<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtarDetalle extends Model
{
    use HasFactory;

    protected $table = 'dsh_ptars_detalle';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_ptar',
        
        // Administrativo
        'administrador_planta',
        'clasificacion_rts',
        'permiso_ambiental',
        'numero_dga_nfa',
        'modelo_gestion',
        
        // Contacto
        'contacto_nombre',
        'contacto_cargo',
        'contacto_telefono',
        'contacto_email',
        
        // Legalidad
        'legalidad_inmueble',
        'titular_inmueble',
        
        // Tecnología
        'tratamiento_primario',
        'tratamiento_secundario',
        'tratamiento_terciario',
        'tipo_tecnologia',
        
        // Estado
        'estado_infraestructura',
        'estado_funcionamiento',
        
        // Descarga
        'tipo_descarga',
        'nombre_medio_receptor',
        'realiza_reuso',
        'clasificacion_reuso',
        'tipo_reuso',
        
        // Monitoreo
        'frecuencia_muestreo',
        'fecha_ultimo_analisis',
        'cumple_limites',
        'es_laboratorio_acreditado',
        'posee_cadena_custodia',
        
        // Notas
        'observaciones'
    ];

    public function ptar()
    {
        return $this->belongsTo(Ptar::class, 'id_ptar', 'id_ptar');
    }
}