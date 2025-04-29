<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoCategorizacion extends Model {
    protected $table = 'tabla_documentos_categorizacion';

    protected $primaryKey = 'DOC_CAT_ID';

    public $timestamps = false;

    protected $fillable = [
        'PROY_ID',
        'EVAL_ID',
        'ID_ESCENARIO',
        'ID_ASAM',
        'LETRA',
        'ID_DOCAT',
        'CODIGO',
        'RUTA_ARCHIVO',
        'ESTADO'
    ];
}
