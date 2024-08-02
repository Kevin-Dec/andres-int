<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoInventario extends Model{
    use HasFactory;
    protected $table = 'PROYECTOS_INVENTARIO';
    protected $primaryKey = 'ID_PROY_IN';
}
