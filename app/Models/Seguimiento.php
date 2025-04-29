<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    use HasFactory;
    protected $table = 'tabla_seguimiento_proyecto_categorizacion';
    protected $primaryKey = 'ID_SEGUIMIENTO';
    public $timestamps = false;
}
