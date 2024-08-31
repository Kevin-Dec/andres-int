<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametrosServidoresFirmaElectronica extends Model {
    use HasFactory;
    protected $table = 'parametros_servidores_firma_electronica';
    protected $primaryKey = 'id_parametro';
    public $timestamps = false;
}
