<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class estadoProgramacion extends Model
{
    use HasFactory;
    protected $table = 'estado_programacion';
    protected $primaryKey = 'ID_ESTADO_PROG';
    public $timestamps = false;
}
