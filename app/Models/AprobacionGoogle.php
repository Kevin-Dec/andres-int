<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AprobacionGoogle extends Model {
    use HasFactory;
    protected $table = 'APROBACIONES_GOOGLE';
    protected $primaryKey = 'ID_APROBACION';
    public $timestamps = false;
}
