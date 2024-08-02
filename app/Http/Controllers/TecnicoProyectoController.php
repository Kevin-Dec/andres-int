<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TecnicoProyecto;
use App\Models\Grupo_Evaluador;
use App\Models\Tecnicos;
use App\Models\TipoAsignacion;
use Illuminate\Support\Facades\Session;
use App\Models\Proyecto;
use App\Models\Evaluacion;
use App\Models\HistorialActividad;
use App\Models\Parametro;
use Exception;
use Illuminate\Support\Facades\Log;

use function PHPUnit\Framework\throwException;

class TecnicoProyectoController extends Controller
{

    //TecnicoProyecto

    public function crear(Request $request, $id){

        $grupos = Grupo_Evaluador::where('GRUE_ACTIVO', '1')->get();
        $tecnicos = Tecnicos::where('GRUE_ID', (sizeof($grupos)) > 0 ? $grupos[0]->GRUE_ID : 0)->where('TECN_ACTIVO','1')->get();
        $tipoAsignacion = TipoAsignacion::where('TIPA_ESTADO', '1')->get();
        $datos = [
            'idEvaluacion' => $id,
            'idDetalle' =>$request->_iddepende,
            'grupos' => $grupos,
            'tecnicos' => $tecnicos,
            'tipoAsignacion' => $tipoAsignacion
        ];
        return view('main.tecnico-proyecto.crear', compact('datos'));
    }

    public function guardar(Request $request){

        $Eval = Session::get('EvalActual');

        $Total = TecnicoProyecto::where('TECP_ACTIVO', 1)->where('evaluacion.EVAL_ID', $request->EVAL_ID)->where('evaluacion.CATE_ID' , $Eval->CATE_ID)
        ->join('evaluacion','evaluacion.EVAL_ID','tecnico_proyecto.EVAL_ID')->join('categorizacion','categorizacion.CATE_ID','evaluacion.CATE_ID')->selectRaw('count(*) as Total')->first();

        $tecnicoProyecto = new TecnicoProyecto();
        $tecnicoProyecto->EVAL_ID  = $request->EVAL_ID;
        $tecnicoProyecto->GRUE_ID  = $request->GRUE_ID;
        $tecnicoProyecto->TECN_ID  = $request->TECN_ID;
        $tecnicoProyecto->TIPA_ID  = $request->TIPA_ID;
        $tecnicoProyecto->TECP_NOTA  = $request->TECP_NOTA;
        $tecnicoProyecto->TECP_FECHAASIGNACION = date("Y-m-d H:i:s");
        $tecnicoProyecto->TECP_ACTIVO  = '1';
        $tecnicoProyecto->USUA_ID = Session::get('id_usuario');
        $tecnicoProyecto->save();

        if($Total->Total == 0){
            $tecnico = Tecnicos::find($request->TECN_ID);
            Proyecto::where('proy_id', $Eval->PROY_ID)->update(['PROY_EVALUADORTEC' => $tecnico->TECN_ALIAS]);

            if($Eval->ACTI_ID != 89 && $Eval->CATE_ID != 3){
                histoActividadController::RegistroActividad($request->TECN_ID, 4, $request->EVAL_ID, '', date('Y-m-d H:i:s'));
                histoActividadController::ActividadEvaluacion($request->EVAL_ID, 4);
                $Eval->ACTI_ID = 4;
                Session::put('EvalActual', $Eval);
            }
        }

        $this->EnviarMail($Eval->PROY_ID, $request->TECN_ID);
    }

    private function EnviarMail($IdProyecto, $IdTecnico){
        try{

            $Template = histoActividadController::GetTemplateEmail(1);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            $Info = histoActividadController::GetEmailByIdEntidad($IdProyecto);

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR","#PROYECTO","#SECTOR","#DESCRIPCION","#ANIO","#INICIALIDENTIFICADOR"],[$Info->PROY_IDENTIFICADOR, $Info->PROY_NOMBRE, $Info->SECT_NOMBRE, $Info->PROY_DESCRIPCION, $Info->PROY_ANIOIDENTIFICADOR, $Info->PROY_INICIALIDENTIFICADOR], $TemplateCuerpo);
            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, Parametro::find(2)->PARA_VALOR], $TemplateHtml);
            $InfoTec = self::GetMailTecnico($IdTecnico);
            EnviarCorreo($InfoTec ,$Asunto, $TemplateHtml);

        }catch(Exception $ex){ }
    }

    public static function GetMailTecnico($IdTecnico){
        try{
            return Tecnicos::where('TECN_ID', $IdTecnico)->where('USUA_ACTIVO', 1)->join('usuario','usuario.USUA_ID','tecnico.USUA_ID')->first()->USUA_LOGIN;
        }catch(Exception $ex){
            return 'apaulino1724@gmail.com';
        }
    }


    public function tecnicosGrupo($id){
        $tecnicos = Tecnicos::where('GRUE_ID', $id )->where('TECN_ACTIVO','1')->get();
        return json_encode($tecnicos);
    }
}
