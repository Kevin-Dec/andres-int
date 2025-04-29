<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiaProyectoDetalle extends Model{
    use HasFactory;
    protected $table = 'pia_proyecto_detalle';
    protected $primaryKey = 'ID_PIA_PROYECTO_DETALLE';
    public $timestamps = false;
}
