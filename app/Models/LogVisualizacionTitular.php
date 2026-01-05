<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogVisualizacionTitular extends Model
{
    protected $table = 'log_visualizacion_titular';
    protected $primaryKey = 'LOGV_ID';
    public $timestamps = true;

    protected $fillable = [
        'DOCU_ID',
        'EVAL_ID',
        'LOGV_NOMBRE',
        'LOGV_DUI',
        'LOGV_FECHA',
        'LOGV_IP'
    ];
}