<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionMuestreo extends Model {
    protected $table = 'cat_configuracion_muestreo';
    protected $primaryKey = 'id_config';
    public $timestamps = false;

    protected $fillable = ['id_parametro', 'punto_monitoreo', 'aplicacion_ptar', 'es_obligatorio'];
}