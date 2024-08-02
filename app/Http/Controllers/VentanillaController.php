<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class VentanillaController extends Controller
{
    public function index(){
        $Notificaciones = $this->GetInfo();
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';
        return view('main.ventanilla.index', compact('Notificaciones','baseUrl'));
    }

    private function GetInfo($palabra = ""){
        $Info = Documento::join('tipo_documento as td', 'td.TIPD_ID', 'documento.TIPD_ID')
        ->join('evaluacion as e', 'e.eval_id', 'documento.eval_id')->join('categorizacion as c', 'c.CATE_ID', 'e.CATE_ID')
        ->join('proyecto as p', 'p.proy_id', 'e.proy_id')->join('actividad as a' , 'a.ACTI_ID' , 'e.ACTI_ID')
        ->where('DOCU_EXTERNO', 1)->where('DOCU_APROBADO')->orwhere('DOCU_APROBADO',2)->orderBy('FECHA')
        ->select('p.PROY_ID', 'e.EVAL_ID', 'documento.created_at as FECHA', 'PROY_NOMBRE', DB::raw("concat(PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR,'-',PROY_ANIOIDENTIFICADOR) as ID"),
        "DOCU_NOTA as NOTAS", "DOCU_APROBADO as APROBADO", "DOCU_ADJUNTO as ADJUNTO", DB::raw("CONCAT('Proceso: ', CATE_NOMBRE) as CATEGORIA"), "td.TIPD_ID as TIPO",
         DB::raw("'' AS sub_tipo"), DB::raw("'' as ID_SUBTIPO"), "e.ACTI_ID",  "e.CATE_ID", "TIPD_NOMBRE", "e.EVAL_FECHAACTIVIDAD", "ACTI_NOMBRE", "documento.DOCU_ID", "DOCU_DESCRIPCION",
          "DOCU_OBSERVACION", "p.USUA_ID", 'DOCU_MIGRADO', 'DOCU_ID');

        if($palabra){
            $Info->where(function($query) use ($palabra){
                $query->orwhere('PROY_NOMBRE', 'like', "%$palabra%");
                $query->orwhere('TIPD_NOMBRE', 'like', "%$palabra%");
                $query->orwhere(DB::raw("concat(PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR,'-',PROY_ANIOIDENTIFICADOR)"), 'like', "%$palabra%");
            });
        }

        return $Info->paginate(25)->withPath(route('buscar-ventanilla', [$palabra]));
    }

    public function Buscar($palabra = ""){
        $Notificaciones = $this->GetInfo($palabra);
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';
        return view('main.ventanilla.viewlist2', compact('Notificaciones', 'baseUrl'));
    }

}
