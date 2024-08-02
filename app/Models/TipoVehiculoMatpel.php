<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoVehiculoMatpel extends Model
{
    use HasFactory;
    protected $table = 'tipo_vehiculo_matpel';
    protected $primaryKey = 'ID_TIPOV';
    public $timestamps = false;
}
