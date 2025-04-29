<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InaProyectoDetalle extends Model{
    use HasFactory;
    protected $table = 'ina_proyecto_detalle';
    protected $primaryKey = 'ID_INA_PROYECTO_DETALLE';
    public $timestamps = false;
}
