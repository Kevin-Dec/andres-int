<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Estudio;
use App\Models\Evaluacion;
use App\Models\Observacion;
use Illuminate\Http\Request;
use App\Models\TipoObservacion;
use App\Models\Proyecto;
use App\Models\Titulares;
use App\Models\EstadoDocumento;

use App\Models\DetalleObservacion;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class observacionController extends Controller
{

    public function tabObservaciones($id){
        $observaciones = $this->GetObservaciones()->where('e.proy_id', $id)->get();
        return view('main.proyectos.detalle-tabs.observaciones.item-observaciones', compact('observaciones'));
    }

    public function ShowModal(Request $request){
        $item = Observacion::find($request->Id);
        $TObservaciones = TipoObservacion::where('TIPO_ACTIVO', 1)->get();
        return view('main.proyectos.detalle-tabs.observaciones.modal', compact('request', 'item', 'TObservaciones'));
    }

    public function ModificarObservacion(Request $request) {

                    $IdEval = Session::get('EvalActual');
                    $IdProyecto = Session::get('EvalActual')->PROY_ID;
                    $observacion = Observacion::find($request->Id);
                    $observacion->OBSE_LEGALES = $request->checkLegal;
                    $observacion->OBSE_TECNICAS = $request->checkTecnica;
                    $observacion->OBSE_NOTAS = $request->Notas;
                    $observacion->TIPO_ID = $request->Tipo;
                    $observacion->OBSE_PLAZO = $request->OBSE_PLAZO;

                if($_FILES["Documento"]['size'] > 0){
                    $observacion->OBSE_ADJUNTO = SaveDoc($request->Documento, $IdProyecto, 'OBSERVACIONES');
                    $observacion->OBSE_MIGRADO = 0;
                }

                $Fecha = date('Y-m-d H:i:s');

                if(isset($request->Elaborado)){
                    $observacion->OBSE_FESTADO = $Fecha;
                    $observacion->OBSE_FELABORADO = $Fecha;
                    $observacion->OBSE_ELABORADO = 1;
                    $observacion->ESTD_ID = 2;

                }else{
                    $observacion->OBSE_ELABORADO = $request->checkElaborado;
                }

                if(isset($request->checkFirmaElectronica)){
                    $observacion->FIRMA_ELECTRONICA = 1;
                }


                $observacion->save();

                if($request->checkElaborado == 1){
                    DocumentoController::EmailParaAprobar($IdProyecto, $request->Notas, $request->OBSE_ADJUNTO, $IdEval, $observacion->OBSE_ID);
                }

                $observaciones = $this->GetObservaciones()->where('observacion.obse_id', $request->Id)->first();


        return view('main.proyectos.detalle-tabs.observaciones.item-observaciones', ['observaciones' => [$observaciones]]);
    }


    public function GetDetalle(Observacion $Info){
        $Observaciones = Observacion::join('detalle_observacion as do', 'do.obse_id', 'observacion.obse_id')
        ->join('estudio as e', 'e.estu_id', 'do.estu_id')->where('do.obse_id', $Info->OBSE_ID)
        ->where('deto_activo', 1)->orderBy('do.DETO_ID', 'desc')->select('do.*', 'ESTU_NOMBRE')->get();

        $Estudios = Estudio::all();

        return view('main.proyectos.detalle-tabs.observaciones.modal-detalle',
        compact('Observaciones', 'Estudios', 'Info'));

    }

    public function DetalleObse(Request $request){
        $Info = new  DetalleObservacion();
        $Info->DETO_OBSERVACION = $request->Descripcion;
        $Info->DETO_TIPO = $request->Tipo;
        $Info->ESTU_ID = $request->Estudio;
        $Info->ESTU_ID = $request->Estudio;
        $Info->OBSE_ID = $request->Observacion;
        $Info->DETO_ACTIVO = 1;
        $Info->DETO_CREACION = date('Y-m-d');
        $Info->save();

        $Info->ESTU_NOMBRE = Estudio::find($Info->ESTU_ID)->ESTU_NOMBRE;

        return view('main.proyectos.detalle-tabs.observaciones.item-detalle', ['Observaciones' => [$Info]]);
    }

    private function GetObservaciones(){

        return Observacion::join('evaluacion as e', 'e.eval_id', 'observacion.eval_id')
        ->join('categorizacion as c', 'c.cate_id', 'e.cate_id')
        ->join('estado_documento as ed', 'ed.estd_id', 'observacion.estd_id')
        ->join('tipo_observacion as to', 'to.tipo_id', 'observacion.tipo_id')
        ->where('observacion.obse_activo', 1)->orderBy('obse_fcreacion', 'desc')
        ->select('observacion.*', 'c.CATE_NOMBRE', 'ed.ESTD_NOMBRE', 'to.TIPO_OBSERVACION', 'OBSE_MIGRADO');
    }


    public function visualizadorObservacionesFirma($idObservacion) {

        $datosObservacion = Observacion::where('OBSE_ID', $idObservacion)->select('observacion.*')->first();
        $datosEvaluacion = Evaluacion::where('EVAL_ID', $datosObservacion->EVAL_ID)->select('evaluacion.*')->first();
        $datosProyecto = Proyecto::where('PROY_ID' , $datosEvaluacion->PROY_ID)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();



        if(is_null($datosObservacion->OBSE_ADJUNTO) && is_null($datosObservacion->OBSE_MIGRADO)) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";

        }else {

            $carpeta = 'PROYECTOS';
            if(is_null($datosObservacion->OBSE_MIGRADO)) {

                $urlDocumento = "http://seaweb.marn.gob.sv/pa_marn_docs/DOCUMENTOS/PROYECTOS" . $datosObservacion->OBSE_ADJUNTO;

            } else {

                //$urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$datosObservacion->OBSE_ADJUNTO", '+20 minutes');
                $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$datosObservacion->OBSE_ADJUNTO");

            }

        }

        return view('main.proyectos.detalle-tabs.observaciones.visualizador-observacion', compact('datosEvaluacion','datosProyecto','datosTitular', 'urlDocumento', 'datosObservacion'));

    }


    public function loadModalConfigObse($obseId) {

        $observacion = Observacion::where('OBSE_ID', $obseId)->select('observacion.*')->first();
        $estadoDocumentos = EstadoDocumento::all();

       return view('main.proyectos.detalle-tabs.observaciones.configurarObservacion', compact('observacion', 'estadoDocumentos'));

    }


    public function saveConfigObse(Request $request) {

        $observacionModificar = Observacion::where('OBSE_ID', $request->OBSE_ID)->select('observacion.*')->first();

        $correspondencia = '';
        if ($request->correspondencia == '') {
            $correspondencia = null;
        } else {
            $correspondencia = $request->correspondencia;
        }

        $observacionModificar->OBSE_ELABORADO = $request->elaborado;
        $observacionModificar->ESTD_ID = $request->estdDoc;
        $observacionModificar->OBSE_ACTIVO= $request->activo;
        $observacionModificar->COD_CORRESPONDENCIA = $correspondencia;
        $observacionModificar->save();

    }

}
