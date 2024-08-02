<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actividadProgramacion extends Model
{
    use HasFactory;
    protected $table = 'actividad_programacion';
    protected $primaryKey = 'ID_ACTIVIDAD_PRO';
    public $timestamps = false;
}
