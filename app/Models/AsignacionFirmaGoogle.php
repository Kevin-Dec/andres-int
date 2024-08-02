<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionFirmaGoogle extends Model {
    use HasFactory;
    protected $table = 'ASIGNACION_FIRMAS_GOOGLE';
    protected $primaryKey = 'ID_ASIGNACION';
    public $timestamps = false;
}
