<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorizacionPorProyecto extends Model {
    use HasFactory;
    protected $table = 'categorizacion_por_proyecto';
    protected $primaryKey = 'idProceso';
    public $timestamps = false;
}
