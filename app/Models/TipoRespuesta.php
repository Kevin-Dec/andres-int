<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoRespuesta extends Model
{
    use HasFactory;
    protected $table = 'tipo_respuesta';
    protected $primaryKey = 'TIPR_ID'; 
    //public $timestamps = false; 
}
