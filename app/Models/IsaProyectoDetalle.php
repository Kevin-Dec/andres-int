<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsaProyectoDetalle extends Model{
    use HasFactory;
    protected $table = 'isa_proyecto_detalle';
    protected $primaryKey = 'ID_ISA_PROYECTO_DETALLE';
    public $timestamps = false;
}
