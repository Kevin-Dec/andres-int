<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametrosFirmaCertificada extends Model {

    use HasFactory;
    protected $table ='parametros_firma_certificada';
    protected $primaryKey = 'id_parametro';
    public $timestamps = false;

}
