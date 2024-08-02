<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteVehiculosMatpel extends Model
{
    use HasFactory;
    protected $table = 'tramite_vehiculos_matpel';
    protected $primaryKey = 'ID_VEHICULO';
    public $timestamps = false;
}
