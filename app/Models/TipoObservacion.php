<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoObservacion extends Model
{
    use HasFactory;
    protected $table = 'tipo_observacion';
    protected $primaryKey = 'TIPO_ID';
    public $timestamps = false;
}
