<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoRequerimiento extends Model
{
    use HasFactory;
    protected $table = 'tipo_requerimiento';
    protected $primaryKey = 'TIPR_ID';
    public $timestamps = false;
}
