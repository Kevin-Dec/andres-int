<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TablaActividadIna extends Model
{
    use HasFactory;
    protected $table = 'tabla_actividad_ina';
    protected $primaryKey = 'ID_INA';
    public $timestamps = false;
}
