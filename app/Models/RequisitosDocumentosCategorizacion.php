<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequisitosDocumentosCategorizacion extends Model {

    protected $table = 'tabla_requisitos_documentos_categorizacion';

    protected $primaryKey = 'ID_REQ_DOC_CATE';

    public $timestamps = false;

    protected $fillable = [
        'PROY_ID',
        'EVAL_ID',
        'ID_ESTADO_DOC',
        'ID_TIPO_DOC_CATE'

    ];
}
