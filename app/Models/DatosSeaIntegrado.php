<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatosSeaIntegrado extends Model
{
    use HasFactory;
    protected $table = 'DATOS_SEA_INTEGRADO';
    protected $primaryKey = 'id';
    public $timestamps = false;
}
