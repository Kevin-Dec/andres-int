<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestadorCalificacion extends Model
{
    use HasFactory;
    protected $table = 'prestador_calificacion';
    protected $primaryKey = 'PROY_ID';
    public $timestamps = false; 
}
