<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoDetalleInventario extends Model{
    use HasFactory;
    protected $table = 'PROYECTOS_DETALLE_INVENTARIO';
    protected $primaryKey = 'ID_PROYD_IN';
}
