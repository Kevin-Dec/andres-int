<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoModificacion extends Model
{
    use HasFactory;
    protected $table = 'tipo_modificacion';
    protected $primaryKey = 'TIPM_ID';
    public $timestamps = false;
}
