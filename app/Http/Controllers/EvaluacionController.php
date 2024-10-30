<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;
use App\Models\Evaluacion;
use App\Models\NumeroCorrelativo;
use App\Models\Proyecto;
use App\Models\TipoRespuesta;
use App\Models\Documento;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class EvaluacionController extends Controller
{
    function addNumeroResolucion(Request $request){

        $evaluacion = (DB::select("SELECT DISTINCT proyecto.PROY_IDENTIFICADOR,proyecto.PROY_INICIALIDENTIFICADOR, evaluacion.EVAL_NUMEROAPROBACION, evaluacion.EVAL_ANIOAPROB,
                                    tipo_respuesta.TIPR_RESPUESTA, categorizacion.CATE_ID, categorizacion.CATE_NOMBRE, actividad.ACTI_NOMBRE, estado_documento.ESTD_NOMBRE, evaluacion.*
                                    FROM evaluacion LEFT JOIN actividad on evaluacion.ACTI_ID = actividad.ACTI_ID
                                    left JOIN estado_documento on evaluacion.ESTD_ID = estado_documento.ESTD_ID
                                    INNER JOIN categorizacion on evaluacion.CATE_ID = categorizacion.CATE_ID
                                    left JOIN tipo_respuesta on evaluacion.TIPR_ID = tipo_respuesta.TIPR_ID
                                    JOIN proyecto on proyecto.proy_id = evaluacion.proy_id WHERE evaluacion.EVAL_ID = ? GROUP BY evaluacion.EVAL_ID, evaluacion.CATE_ID
                                    ORDER BY evaluacion.CATE_ID DESC", [$request->EVAL_ID]))[0];

        $lstRespuestas = DB::select("SELECT * from tipo_respuesta
                                    WHERE tipo_respuesta.TIPR_ACTIVO = 1 and tipo_respuesta.TIPR_CATEMOSTRAR = ? or tipo_respuesta.TIPR_CATEMOSTRAR = 0 and TIPR_ACTIVO = 1
                                    ORDER BY tipo_respuesta.TIPR_RESPUESTA DESC", [$evaluacion->CATE_ID]);

            $numeroResolucion = "";
            $nombreBoton = "Tomar número";
            $estadoBoton = true;
            $estadoInputs = true;

            if ($request->action == 'cargar') {
                if( isset($evaluacion->PROY_INICIALIDENTIFICADOR) && isset($evaluacion->PROY_IDENTIFICADOR) && isset($evaluacion->EVAL_NUMEROAPROBACION) && isset($evaluacion->EVAL_ANIOAPROB) ){

                  $numeroResolucion =  $evaluacion->PROY_INICIALIDENTIFICADOR." ".$evaluacion->PROY_IDENTIFICADOR." -R- ".$evaluacion->EVAL_NUMEROAPROBACION. " - ".$evaluacion->EVAL_ANIOAPROB;
                  $estadoBoton = false;

                }else{
                    $numeroResolucion ="Aún no asignado";
                }

                if (!isset($request->ACTI_ID) && $request->ACTI_ID != 13) {
                    $numeroResolucion ='Aún no asignado, para asignar un número debes haber registrado la actividad de "Emisión de dictamen y resolución"';
                    $estadoBoton = false;
                }
                if (!isset($request->ACTI_ID) && ($request->ACTI_ID == 49 || $request->ACTI_ID == 62)) {
                    $numeroResolucion ='El número de respuesta N1 aún no es automatica';
                    $nombreBoton = "Guardar";
                }

                return view('main.proyectos.detalle-tabs.resolucion.modal_numeroResolucion',
                            ['evaluacion' => $evaluacion,  'lstRespuestas' => $lstRespuestas, 'numeroResolucion' => $numeroResolucion, 'nombreBoton' => $nombreBoton, 'estadoBoton' => $estadoBoton ]);
            }else{
                //Guardar los datos
                $nuvoNumeroResolucion = 0;
                if ($request->ACTI_ID != 49 && $request->ACTI_ID != 62) {
                    $nuvoNumeroResolucion = $this->numeroAutorizacion($request->EVAL_ID, $request->TIPR_ID);
                }

                $year = date('Y');
                $evaluacionUpdate = Evaluacion::find($request->EVAL_ID);
                $evaluacionUpdate->EVAL_NOTA = $request->EVAL_NOTA;
                $evaluacionUpdate->TIPR_ID = $request->TIPR_ID;
                if($request->TIPR_ID==1){
                   $evaluacionUpdate->EVAL_NUMEROAPROBACION = 0;
                }else{
                   $evaluacionUpdate->EVAL_NUMEROAPROBACION = $nuvoNumeroResolucion;
                }
                $evaluacionUpdate->EVAL_ANIOAPROB = $year;
                $evaluacionUpdate->save();

                $proyecto = Proyecto::find($evaluacion->PROY_ID);
                $resultNumeroCorrelativo = $proyecto->PROY_INICIALIDENTIFICADOR . " " . $proyecto->PROY_IDENTIFICADOR . " -R- " . $evaluacionUpdate->EVAL_NUMEROAPROBACION . " - " .$evaluacionUpdate->EVAL_ANIOAPROB;

                $tipoRespuesta = TipoRespuesta::find($request->TIPR_ID);

                $data = array(
                    "lblNumeroResolucion".$evaluacion->EVAL_ID => $resultNumeroCorrelativo,
                    "lblTIPR_RESPUESTA" => $tipoRespuesta->TIPR_RESPUESTA,
                    "lblNotas" => $evaluacionUpdate->EVAL_NOTA,
                );

                return response()->json([
                    'data' => $data,
                    'contenido' => "Resolucion",
                ]);
            }
    }


    function numeroAutorizacion ($EVAL_ID, $TIPR_ID ){

        $tipoCorrelativo = "";
        switch ($TIPR_ID) {
            case 3:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_PROYECTO_TDR";
                break;
            case 9:
            case 10:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_MODF";
                break;
            case 11:
            case 12:
            case 14:
            case 15:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_RR";
                break;

            case 13:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_DE";
                break;

            case 16:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_MODF";
                break;

            case 18:
            case 19:
            case 20:
                $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_AUDIT";
                break;

            default:
            $tipoCorrelativo = "NUMERO_DE_AUTORIZACION_PROYECTO";
                break;
        }

        $year = date('Y');
        $numeroCorrelativo = NumeroCorrelativo::where('NUMC_NOMBRE', $tipoCorrelativo)->where('NUMC_ANIO', $year)->select('*')->first();
        $numeroCorrelativo->NUMC_CORRELATIVO = $numeroCorrelativo->NUMC_CORRELATIVO + 1;
        $evaluacion = Evaluacion::find($EVAL_ID);

        if (!is_numeric($evaluacion->EVAL_NUMEROAPROBACION)) {
            $evaluacion->EVAL_NUMEROAPROBACION = $numeroCorrelativo->NUMC_CORRELATIVO;
            $evaluacion->EVAL_ANIOAPROB = $year;
        }

        if ($TIPR_ID == 3) {
            $proyecto = Proyecto::find($evaluacion->PROY_ID);
            $proyecto->PROY_TDR = $numeroCorrelativo->NUMC_CORRELATIVO;
            $proyecto->PROY_ANIOTDR = $year;
            $proyecto->save();
        }
        $numeroCorrelativo->save();
        $evaluacion->save();

        return $numeroCorrelativo->NUMC_CORRELATIVO;
    }

    public function tabResolucion($id){

        $baseUrl = Session::get('url_docs') . '/PROYECTOS';
        $lstResoluciones = $this->GetInfo($id)->get();

        return view('main.proyectos.detalle-tabs.resolucion.tab-resolucion', ['lstResoluciones' => $lstResoluciones, 'baseUrl' => $baseUrl]);
    }

    private function GetInfo($id){
        return Evaluacion::leftjoin('actividad as a', 'a.acti_id', 'evaluacion.estd_id')->where('evaluacion.proy_id', $id)
        ->leftjoin('estado_documento as ed', 'ed.estd_id', 'evaluacion.estd_id')->join('categorizacion as c', 'c.cate_id', 'evaluacion.cate_id')
        ->leftjoin('tipo_respuesta as tr', 'tr.tipr_id', 'evaluacion.tipr_id')->join('proyecto as p', 'p.proy_id', 'evaluacion.proy_id')
        ->orderBy('evaluacion.EVAL_FECHACATEGORIZACION')->distinct()
        ->select('p.PROY_IDENTIFICADOR','p.PROY_INICIALIDENTIFICADOR',
        'tr.TIPR_RESPUESTA', 'c.CATE_NOMBRE', 'a.ACTI_NOMBRE', 'ed.ESTD_NOMBRE', 'evaluacion.*', 'tr.TIPR_ID');
    }


    public function ShowModalEdit(Request $request) {

        $info = $this->GetInfo($request->id)->where('evaluacion.eval_id', $request->evaluacion)->first();

        $TiposRespuesta =  TipoRespuesta::where('TIPR_ACTIVO', 1)->where(function($query) use ($request){
            $query->where('TIPR_CATEMOSTRAR', $request->categoria)->orwhere('TIPR_CATEMOSTRAR', 0);
        })->orderBy('TIPR_RESPUESTA', 'desc')->select('TIPR_ID as id', 'TIPR_RESPUESTA as titulo')->get();

        return view('main.proyectos.detalle-tabs.resolucion.modal-edit', compact('info', 'TiposRespuesta'));
    }

    public function ModalDocumento(Request $request){
        $tipoDocumento = proyectoCont::listaTipoDocumentos("EVALUACION_OTROS");
        return view('main.proyectos.detalle-tabs.evaluacion-ambiental.modal', compact('tipoDocumento', 'request'));
    }


    public function actualizar(Request $request){

        $rutaArchivo = "";
        $evaluacion = Evaluacion::find($request->EVAL_ID);

        if ($request->DOCU_ADJUNTO) {

            $rutaArchivo = SaveDoc($request->DOCU_ADJUNTO, $evaluacion->PROY_ID, 'RESOLUCIONES');
            $evaluacion->EVAL_RESPUESTAADJUNTO = $rutaArchivo;
            $evaluacion->EVAL_MIGRADO = 0;
            $documento = new Documento();
            $documento->EVAL_ID = $request->EVAL_ID;

            $documento->TIPD_ID = 35;
            $documento->DOCU_NOTA = "Archivo de resolución";
            $documento->DOCU_ADJUNTO = $rutaArchivo;

            $documento->save();
        }

        $evaluacion->EVAL_NUMEROAPROBACION = $request->EVAL_NUMEROAPROBACION;
        $evaluacion->EVAL_ANIOAPROB = $request->EVAL_ANIOAPROB;
        $evaluacion->TIPR_ID = $request->TIPR_ID;
        $evaluacion->EVAL_NOTA = $request->EVAL_NOTA;
        $evaluacion->EVAL_TIPOLIBERACIONFIANZA = $request->EVAL_TIPOLIBERACIONFIANZA;
        $evaluacion->EVAL_MONTOFIANZALIBERACION = $request->EVAL_MONTOFIANZALIBERACION;
        $evaluacion->EVAL_RESPUESTAADJUNTO = $rutaArchivo;
        if (isset($request->checkAprobado)) {
            $evaluacion->EVAL_ELABORADO = 1;
            $evaluacion->EVAL_FECHAESTADODOCUMENTO = $evaluacion->EVAL_FECHAELABORADO = date('Y:m:d H:i:s');
            $evaluacion->ESTD_ID = 2;
            //DocumentoController::EmailParaAprobar(Session::get('EvalActual')->PROY_ID, "Resolución Ambiental", $rutaArchivo, $documento->EVAL_ID, $documento->DOCU_ID);
        }

        if(isset($request->checkFirmaElectronica)) {
            $evaluacion->FIRMA_ELECTRONICA = 1;
        }

        $evaluacion->save();
        return $this->tabResolucion($evaluacion->PROY_ID);
    }

    public function ActividadDoc(Request $request) {
        $Actividad = Actividad::find($request->actividad);
        $Evaluacion = Session::get('EvalActual');

        if($Actividad->TABLA_REFERENCIA == 'FIANZAS_CORR') {
            DocumentoController::EmailParaAprobar($Evaluacion->PROY_ID, "Solicitud de corrección de fianza", '$UrlDoc', $Evaluacion->EVAL_ID, '$IdDoc');
        }

        histoActividadController::ActividadEvaluacion($Evaluacion->EVAL_ID, $request->actividad);
        histoActividadController::RegistroActividad(Session::get('TECN_ID', 0), $request->actividad, $Evaluacion->EVAL_ID, $request->comentario, date('Y-m-d H:i:s'), $request->Referencia);
    }

    public function getEvaluacion($idEval) {

        $evaluacion = Evaluacion::where('EVAL_ID', $idEval)->select('evaluacion.*')->first();

        return $evaluacion;

    }

    public function saveEvaluacion(Request $request) {

           $evaluacion = Evaluacion::where('EVAL_ID', $request->idEvaluacion)->select('evaluacion.*')->first();
           $proyecto = Proyecto::where('PROY_ID',$evaluacion->PROY_ID)->select('proyecto.*')->first();

           $tipoRespuesta = '';
           $numeroAprobacion = '';
           $anioAprobacion = '';
           $elaborado = '';
           $estadoDocumento = '';
           $correspondencia = '';
           $respuestaAprobacion = '';

           if($request->tipoRes == '') {
               $tipoRespuesta = NULL;
           } else {
               $tipoRespuesta = $request->tipoRes;
           }


           if($request->nAprob == '') {
               $numeroAprobacion = NULL;
           } else {
               $numeroAprobacion = $request->nAprob;
           }


           if($request->anioAprob == '') {
               $anioAprobacion = NULL;
           } else {
               $anioAprobacion = $request->anioAprob;
           }


           if($request->elaborado == 2) {
               $elaborado = NULL;
           } else {
               $elaborado = $request->elaborado;
           }


           if($request->estadoDoc == 2) {
               $estadoDocumento = NULL;
           } else {
               $estadoDocumento = $request->estadoDoc;
           }


           if($request->correspondencia == '') {
               $correspondencia = NULL;
           } else {
                $correspondencia = $request->correspondencia;
           }


           if($request->respuestaAprob == '') {
               $respuestaAprobacion = NULL;
           }else {
               $respuestaAprobacion = $request->respuestaAprob;
           }

           //actualizar evaluacion
           $evaluacion->ACTI_ID = $request->actividad;
           $evaluacion->TIPR_ID = $tipoRespuesta;
           $evaluacion->EVAL_NUMEROAPROBACION = $numeroAprobacion;
           $evaluacion->EVAL_ANIOAPROB = $anioAprobacion;
           $evaluacion->EVAL_ELABORADO = $elaborado;
           $evaluacion->ESTD_ID = $estadoDocumento;
           $evaluacion->COD_CORRESPONDENCIA = $correspondencia;
           $evaluacion->EVAL_RESPUESTAAPROBACION = $respuestaAprobacion;
           $evaluacion->CATE_ID = $request->idCate;
           $evaluacion->save();

           //actualizar proyecto
           $proyecto->CATE_ID = $request->idCate;
           $proyecto->ACTI_ID = $request->actividad;
           $proyecto->save();


    }

    public function setEvaluacionActiva (Request $request) {

        $evaluacion = Evaluacion::where('EVAL_ID', $request->idEvaluacion)->select('evaluacion.*')->first();

        //desactivar evaluaciones
        $evaluacionesAll = Evaluacion::where('PROY_ID', $evaluacion->PROY_ID)->where('EVAL_ID', '!=', $request->idEvaluacion )->get();

        foreach($evaluacionesAll as $itemEval) {
             $itemEval->EVAL_ACTIVO = 0;
             $itemEval->save();

        }

        $evaluacion->EVAL_ACTIVO = 1;
        $evaluacion->save();

        $this->saveEvaluacion($request);

    }


}
