<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class programacionActividadesTecnicos extends Model{
    use HasFactory;
    protected $table = 'programacion_actividades_tecnicos';
    protected $primaryKey = 'ID_PROGRAMACION_TECNICO';
    public $timestamps = false;
}
