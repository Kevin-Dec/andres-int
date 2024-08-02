<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAprobacionGoogle extends Model {
    use HasFactory;
    protected $table = 'TIPO_APROBACION_GOOGLE';
    protected $primaryKey = 'ID_TIPO_APROBACION';
}
