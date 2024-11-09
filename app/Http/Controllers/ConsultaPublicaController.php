<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ConsultaPublica;
use App\Models\Proyecto;
use App\Models\Evaluacion;
use App\Models\Titulares;
use App\Models\Documento;
use App\Models\EstadoDocumento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ConsultaPublicaController extends Controller
{
    public function actualizar(Request $request, $id){

        $consultaPublica = ConsultaPublica::find($id);
        $consultaPublica->CONP_FINICIO = $request->CONP_FINICIO;
        $consultaPublica->CONP_FFIN = $request->CONP_FFIN;
        $consultaPublica->CONP_LUGAR = $request->CONP_LUGAR;
        $consultaPublica->CONP_TIPO = $request->CONP_TIPO;
        $consultaPublica->CONP_APROBADA = $request->Aprobado;
        $consultaPublica->CONP_NOTAS = $request->CONP_NOTAS;
        $consultaPublica->CONP_PLAZO = $request->CONP_PLAZO;

        if(isset($request->documento)){
            $consultaPublica->CONP_ADJUNTO = SaveDoc($request->documento, $request->proyecto, 'CONSULTA_PUBLICA');
            $consultaPublica->CONP_MIGRADO = 0;
        }

        if($consultaPublica->CONP_FELABORADO == null || $consultaPublica->CONP_FELABORADO == ''){
            $consultaPublica->CONP_FELABORADO = $consultaPublica->CONP_FESTADODOC = date('Y-m-d H:i:s');
            $consultaPublica->ESTD_ID = 2;
        }

        if(isset($request->checkFirmaElectronica)){
            $consultaPublica->FIRMA_ELECTRONICA = 1;
        }

        $consultaPublica->CONP_ELABORADO = $request->Aprobado;
        $consultaPublica->save();

        if($request->Aprobado == 1 && $consultaPublica->CONP_FAPROBADA == ''){

            // $IdProyecto, $TipoDoc, $UrlDoc, $IdEval, $IdDoc
            DocumentoController::EmailParaAprobar(Session::get('EvalActual')->PROY_ID, "Nota de Consulta publica 25 " . $consultaPublica->CONP_TIPO, $consultaPublica->CONP_ADJUNTO, $consultaPublica->EVAL_ID, $consultaPublica->CONP_ID);
        }

        $item = ConsultaPublica::join('evaluacion as e', 'e.eval_id', 'consulta_publica.eval_id')
        ->join('estado_documento as ed', 'ed.estd_id', 'consulta_publica.estd_id')
        ->where('conp_id', $id)->first();

        return view('main.proyectos.detalle-tabs.consulta-publica.consulta-item', compact('item'));
    }

    public function ModaEdit(Request $request){
        $EvalActual = Session::get('EvalActual');

        $TipoDocs = DocumentoController::GetTipoDocsAuditoria($EvalActual->CATE_ID, 'CONSULTA_PUBLICA', 3);
        Session::put('Vista','main.proyectos.detalle-tabs.consulta-publica.item-consulta-publica');

        $Prestadores = DB::table('prestador_proyecto as pp')->join('proyecto as p', 'pp.PROY_ID', 'p.PROY_ID')
            ->join('prestadores_servicios_ambientales as ps', 'pp.ID_PRESTADOR', 'ps.id')->where('pp.PROY_ID',$EvalActual->PROY_ID)
            ->get(['ps.NOMBRE', 'ps.id', 'ps.NACIONALIDAD', 'ps.FECHA_INGRESO', 'pp.PROY_ID', 'pp.ID_PRESTADOR']);

        $request->Url = route('tabDocs-modificar');
        $Docitem = Documento::find($request->Id);

        return view('main.proyectos.detalle-tabs.documentos.modal', compact('TipoDocs','EvalActual','request', 'Docitem', 'Prestadores'));
    }

    public function ModalConsulta($id){
        $item = ConsultaPublica::join('evaluacion as e', 'e.eval_id', 'consulta_publica.eval_id')
        ->join('estado_documento as ed', 'ed.estd_id', 'consulta_publica.estd_id')
        ->where('conp_id', $id)->first();

        return view('main.proyectos.detalle-tabs.consulta-publica.modal', compact('item'));
    }

    public function tabConsultaPublica($id){

        $Evaluacion =Session::get('EvalActual');
        $documentos = DocumentoController::listaDocumentos("CONSULTA_PUBLICA", $id);
        $tipoDocumento = DocumentoController::GetTipoDocsAuditoria($Evaluacion->CATE_ID, 'CONSULTA_PUBLICA', 3);

        $EVAL_ID = $Evaluacion->EVAL_ID;
        $consultasPublicas = DB::select("select * from consulta_publica cp, evaluacion e, estado_documento ed where e.EVAL_ID = cp.EVAL_ID and ed.ESTD_ID = cp.ESTD_ID and e.PROY_ID = ?", [$id]);

        $baseUrl = Session::get('url_docs') . '/PROYECTOS';
        return view('main.proyectos.detalle-tabs.consulta-publica.tab-consulta-publica',
        ['consultasPublicas' => $consultasPublicas, 'documentos' => $documentos, 'tipoDocumento' => $tipoDocumento, 'PROY_ID' => $id, 'EVAL_ID' => $EVAL_ID, 'baseUrl' => $baseUrl ]);
    }



    public function visualizadorConsultaPublicaFirma($idConsultaPublica){

        $datosConsultaPublica = ConsultaPublica::where('CONP_ID', $idConsultaPublica)->select('consulta_publica.*')->first();
        $datosEvaluacion = Evaluacion::where('EVAL_ID', $datosConsultaPublica->EVAL_ID)->select('evaluacion.*')->first();
        $datosProyecto = Proyecto::where('PROY_ID' , $datosEvaluacion->PROY_ID)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();



        if(is_null($datosConsultaPublica->CONP_ADJUNTO) && is_null($datosConsultaPublica->CONP_MIGRADO)) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";

        }else {

            $carpeta = 'PROYECTOS';
            if($datosConsultaPublica->CONP_MIGRADO == 1) {

                $urlDocumento = "http://seaweb.marn.gob.sv/pa_marn_docs/DOCUMENTOS/PROYECTOS" . $datosConsultaPublica->CONP_ADJUNTO;

            } else {

                //$urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$datosConsultaPublica->CONP_ADJUNTO", '+20 minutes');
               $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$datosConsultaPublica->CONP_ADJUNTO");


            }

        }

        return view('main.proyectos.detalle-tabs.consulta-publica.visualizador-consultaPublica', compact('datosEvaluacion','datosProyecto','datosTitular', 'urlDocumento', 'datosConsultaPublica'));

    }


    public function loadModalCpub($cpubId) {

        $consulta = ConsultaPublica::where('CONP_ID', $cpubId)->select('consulta_publica.*')->first();
        $estadoDocumentos = EstadoDocumento::all();

       return view('main.proyectos.detalle-tabs.consulta-publica.configurarCpub', compact('consulta', 'estadoDocumentos'));


    }


    public function saveConfigCpub(Request $request) {

        $consultaModificar = ConsultaPublica::where('CONP_ID', $request->CONP_ID)->select('consulta_publica.*')->first();

        $correspondencia = '';

        if($request->COD_CORRESPONDENCIA_CP == '') {
              $correspondencia = null;
        } else {
           $correspondencia = $request->COD_CORRESPONDENCIA_CP;
        }


        $consultaModificar->ESTD_ID = $request->ESTD_ID;
        $consultaModificar->CONP_ACTIVO= $request->CONP_ACTIVO;
        $consultaModificar->COD_CORRESPONDENCIA_CP = $correspondencia;
        $consultaModificar->save();

    }
}
