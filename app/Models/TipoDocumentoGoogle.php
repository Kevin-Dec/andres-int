<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumentoGoogle extends Model {
    use HasFactory;
    protected $table = 'TIPO_DOCUMENTO_GOOGLE';
    protected $primaryKey = 'ID_TIPO_DOCUMENTO_GOOGLE';
}
