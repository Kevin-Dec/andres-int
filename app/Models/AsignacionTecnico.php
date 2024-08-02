<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionTecnico extends Model
{
    use HasFactory;
    protected $table = 'asignacion_tecnico';
    protected $primaryKey = 'ID_ASIGNACION_TECNICOS';
    public $timestamps = false;
}
