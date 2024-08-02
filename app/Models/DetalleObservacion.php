<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleObservacion extends Model
{
    use HasFactory;
    protected $table = "detalle_observacion";
    protected $primaryKey = 'DETO_ID';
    public $incrementing = true;
    public $timestamps = false;
}
