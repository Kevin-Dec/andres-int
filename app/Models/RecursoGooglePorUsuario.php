<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursoGooglePorUsuario extends Model
{
    use HasFactory;
    protected $table = 'RECURSOS_GOOGLE_POR_USUARIO';
    protected $primaryKey = 'ID_VINCULACION';
    public $timestamps = false;
}
