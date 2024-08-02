<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TipoRespuestaController extends Controller
{
    public function getLstRespuestas($id){

        return DB::select("SELECT tipo_respuesta.TIPR_ID as id, tipo_respuesta.TIPR_RESPUESTA as titulo
                            from tipo_respuesta
                            WHERE tipo_respuesta.TIPR_ACTIVO = 1 and (tipo_respuesta.TIPR_CATEMOSTRAR = ? or tipo_respuesta.TIPR_CATEMOSTRAR = 0)
                            ORDER BY tipo_respuesta.TIPR_RESPUESTA DESC", [$id]);
    }
}
