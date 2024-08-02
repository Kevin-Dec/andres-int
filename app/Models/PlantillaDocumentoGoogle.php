<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantillaDocumentoGoogle extends Model {
    use HasFactory;
    protected $table = 'PLANTILLA_DOCUMENTO_GOOGLE';
    protected $primaryKey = 'ID_PLANTILLA_GOOGLE';
    public $timestamps = false;
}
