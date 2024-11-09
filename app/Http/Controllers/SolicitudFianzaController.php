<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SolicitudFianza;
use App\Models\Documento;
use App\Models\Evaluacion;
use App\Models\Proyecto;
use App\Models\Titulares;
use App\Models\EstadoDocumento;
use App\Models\Fondo;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class SolicitudFianzaController extends Controller
{

    public function tabFianza($id){

        $plazoFianza = $this->GetFianza([$id]);
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';
        return view('main.proyectos.detalle-tabs.fianza.tab-fianza', compact('plazoFianza','baseUrl'));
    }

    public function GetModalFianza(Request $request){
        $item = SolicitudFianza::find($request->Id);
        $lstFondo = Fondo::get();
        return view( 'main.proyectos.detalle-tabs.fianza.modal-edit', compact('item','lstFondo','request'));
    }

    private function GetFianza($params, $wheres = ''){

        return DB::select("SELECT solicitud_fianza.*, estado_documento.ESTD_NOMBRE, fondo.FOND_NOMBRE
                    from solicitud_fianza inner join evaluacion on solicitud_fianza.EVAL_ID = evaluacion.EVAL_ID
                    INNER JOIN estado_documento on solicitud_fianza.ESTD_ID = estado_documento.ESTD_ID
                    left JOIN fondo on fondo.FOND_ID = solicitud_fianza.CONV_ID
                    where evaluacion.PROY_ID = ? and solicitud_fianza.SOLF_ACTIVO = 1  $wheres
                    ORDER BY solicitud_fianza.SOLF_ID desc", $params);;
    }

    //
    function actualizar(Request $request){

        $rutaArchivo = "";
        $solicitud = SolicitudFianza::find($request->Id);
        $EVAL_ID = $solicitud->EVAL_ID;
        $evaluacion = Evaluacion::find($EVAL_ID);
        $Fecha = date('Y-m-d H:i:s');
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';

        if (isset($request->DOCU_ADJUNTO)) {
            $rutaArchivo = SaveDoc($request->DOCU_ADJUNTO, $evaluacion->PROY_ID, 'FIANZAS');
            /*$documento = new Documento();
            $documento->EVAL_ID = $EVAL_ID;
            $documento->TIPD_ID = 17;            //solicitud de fianza
            $documento->DOCU_NOTA = "Archivo de la solicitud de fianza: ". $request->Id;
            $documento->DOCU_ADJUNTO = $rutaArchivo;*/
            $solicitud->SOLF_ADJUNTO = $rutaArchivo;
        }

        //set nuevos valores desde el form
        $solicitud->SOLF_MONTO = $request->SOLF_MONTO;
        $solicitud->SOLF_PLAZO = $request->SOLF_PLAZO;
        $solicitud->SOLF_NOTAS = $request->SOLF_NOTAS;
        $solicitud->SOLF_PLAZO_DOC = $request->SOLF_PLAZO_DOC;
        if ($request->FOND_ID > 0) {
            $solicitud->CONV_ID = $request->FOND_ID;
        }
        $solicitud->CONV_MONTO = $request->CONV_MONTO;
        $solicitud->CONV_PLAZO = $request->CONV_PLAZO;

        if($request->checkElaborado == 'on'){
            $solicitud->SOLF_ELABORADO = 1;
            $solicitud->SOLF_FELABORADO = $Fecha;
            $solicitud->SOLF_FESTADODOC = $Fecha;
            $solicitud->ESTD_ID = 2;
            // $IdProyecto, $TipoDoc, $UrlDoc, $IdEval, $IdDoc
            DocumentoController::EmailParaAprobar(Session::get('EvalActual')->PROY_ID, "Nota de Solicitud de fianza", $request->SOLF_ADJUNTO, $EVAL_ID, $solicitud->SOLF_ADJUNTO);
        }

        if(isset($request->checkFirmaElectronica)){
            $solicitud->FIRMA_ELECTRONICA = 1;
        }

        $solicitud->save();

        $plazoFianza = $this->GetFianza([ Session::get('EvalActual')->PROY_ID, $request->Id], ' and SOLF_ID = ? ');
        return view('main.proyectos.detalle-tabs.fianza.tab-fianza', ['plazoFianza' => $plazoFianza, 'baseUrl' => $baseUrl]);

    }


    public function visualizadorFianzaFirma($idFianza){

        $datosFianza = SolicitudFianza::where('SOLF_ID', $idFianza)->select('solicitud_fianza.*')->first();
        $datosEvaluacion = Evaluacion::where('EVAL_ID', $datosFianza->EVAL_ID)->select('evaluacion.*')->first();
        $datosProyecto = Proyecto::where('PROY_ID' , $datosEvaluacion->PROY_ID)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();



        if(is_null($datosFianza->SOLF_ADJUNTO) && is_null($datosFianza->SOLF_MIGRADA)) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";

        }else {

            $carpeta = 'PROYECTOS';
            if($datosFianza->SOLF_MIGRADA == 1) {

                $urlDocumento = "http://seaweb.marn.gob.sv/pa_marn_docs/DOCUMENTOS/PROYECTOS" . $datosFianza->SOLF_ADJUNTO;

            } else {

                //$urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$datosFianza->SOLF_ADJUNTO", '+20 minutes');
                $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$datosFianza->SOLF_ADJUNTO");

            }

        }

        return view('main.proyectos.detalle-tabs.fianza.visualizador-fianza', compact('datosEvaluacion','datosProyecto','datosTitular', 'urlDocumento', 'datosFianza'));

    }



    public function loadModalSolf($solfId) {

        $fianza = SolicitudFianza::where('SOLF_ID', $solfId)->select('solicitud_fianza.*')->first();
        $estadoDocumentos = EstadoDocumento::all();

       return view('main.proyectos.detalle-tabs.fianza.configurar_solf', compact('fianza', 'estadoDocumentos'));


    }


    public function saveConfigSolf(Request $request) {

        $fianzaModificar = SolicitudFianza::where('SOLF_ID', $request->SOLF_ID)->select('solicitud_fianza.*')->first();

        $correspondencia = '';

        if($request->COD_CORRESPONDENCIA == '') {
              $correspondencia = null;
        } else {
           $correspondencia = $request->COD_CORRESPONDENCIA;
        }


        $fianzaModificar->ESTD_ID = $request->ESTD_ID;
        $fianzaModificar->SOLF_ACTIVO= $request->SOLF_ACTIVO;
        $fianzaModificar->COD_CORRESPONDENCIA = $correspondencia;
        $fianzaModificar->save();

    }


}
