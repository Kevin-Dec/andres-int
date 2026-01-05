<?php

namespace App\Http\Controllers;
use App\Models\Documento;
use Carbon\Carbon;
use App\Models\Observacion;
use App\Models\SolicitudFianza;
use App\Models\TipoDocumento;
use App\Models\EstadoDocumento;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailMailable;
use App\Models\Evaluacion;
use App\Models\Parametro;
use App\Models\DocumentosVarios;
use App\Models\PrestadorServicios;
use App\Models\Tracking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Models\LogVisualizacionTitular;

class DocumentoController extends Controller
{
    //


    public function verHistorialVisualizacion($idDocumento)
    {
        // Obtenemos el historial
        $logs = LogVisualizacionTitular::where('DOCU_ID', $idDocumento)
             ->orderBy('LOGV_FECHA', 'desc')
                ->get();

        // --- CORRECCIÓN DE LA RUTA DE LA VISTA ---
        // Antes era: 'main.documentos.modal_historial_visualizacion'
        // Ahora debe coincidir con tu carpeta:
        return view('main.proyectos.detalle-tabs.documentos.modal_historial_visualizacion', compact('logs'));
    }

    public function guardar(Request $request){

        //return DB::transaction(function() use($request){

            $this->MakeProcess($request->PROY_ID, $request);

            $item = DB::select("SELECT tipo_documento.TIPD_NOMBRE, TIPD_NOMBRE as tipo,  categorizacion.CATE_NOMBRE, documento.*, prestadores_servicios_ambientales.NOMBRE
            FROM categorizacion, evaluacion, tipo_documento, documento LEFT JOIN prestadores_servicios_ambientales on documento.ID_PRESTADOR = prestadores_servicios_ambientales.id
            where documento.EVAL_ID = evaluacion.EVAL_ID and
            evaluacion.PROY_ID = ? and
            documento.TIPD_ID = tipo_documento.TIPD_ID and
            evaluacion.CATE_ID = categorizacion.CATE_ID and tipo_documento.TABLA_REFERENCIA = ? order by documento.DOCU_ID desc limit 1", [ $request->PROY_ID, $request->TABLA_REFERENCIA]);

            if(isset($request->Vista)){
                $request->Vista = 'main.proyectos.detalle-tabs.auditoria.item-auditoria';
            }else{
                $request->Vista = 'main.proyectos.detalle-tabs.evaluacion-ambiental.item-evaluacion-ambiental';
            }

            return View($request->Vista, ['item' => $item[0]]);
        //});
    }

    public function TrackingDocumento($evaluacion, $migrado, $url, $tipo, $urlFull = 1){
        $info = Evaluacion::join('proyecto as p', 'p.proy_id', 'evaluacion.proy_id')
        ->join('titular as t', 't.titu_id', 'p.titu_id')->where('eval_id', $evaluacion)->first();

        $url = str_replace('-', '/', $url);

        $tracking = new Tracking();
        $tracking->fecha = date('Y-m-d H:i:s');
        $tracking->id_usuario = Session::get('id_usuario');
        $tracking->ip_address = request()->ip();
        $tracking->actividad = "Descarga|$info->PROY_IDENTIFICADOR-$info->PROY_ANIOIDENTIFICADOR|$info->PROY_NOMBRE|$info->TITU_NOMBRE|$tipo|$url";
        $tracking->save();

        if($urlFull){
            $url = DocMigrado($url, $migrado);
        }

        return redirect($url);
    }

    public function ShowModal(Request $request) {
        $EvalActual = Session::get('EvalActual');

        if($request->Tipo == 0){
            $request->Url = route('tabDocs-saveEntrada');
            $TipoDocs = avisoNotiController::GetListaTipoDocumentos($EvalActual->CATE_ID, $EvalActual->ACTI_ID, 'ENTRADA','MANUAL');
            Session::put('Vista','main.proyectos.detalle-tabs.documentos.item-documentosE');
        }else{
            $request->Url = route('tabDocs-saveSalida');
            $TipoDocs = avisoNotiController::GetListaTipoDocumentos($EvalActual->CATE_ID, 0, 'SALIDA','MANUAL');
            Session::put('Vista','main.proyectos.detalle-tabs.documentos.item-documentosS');
        }

        $Prestadores = DB::table('prestador_proyecto as pp')->join('proyecto as p', 'pp.PROY_ID', 'p.PROY_ID')
            ->join('prestadores_servicios_ambientales as ps', 'pp.ID_PRESTADOR', 'ps.id')->where('pp.PROY_ID',$EvalActual->PROY_ID)
            ->get(['ps.NOMBRE', 'ps.id', 'ps.NACIONALIDAD', 'ps.FECHA_INGRESO', 'pp.PROY_ID', 'pp.ID_PRESTADOR']);

        if($request->Id == 0){
            $Docitem = new Documento();
        }else{
            $request->Url = route('tabDocs-modificar');
            $Docitem = Documento::find($request->Id);
        }

        return view('main.proyectos.detalle-tabs.documentos.modal', compact('TipoDocs','EvalActual','request', 'Docitem', 'Prestadores'));
    }

    public function ModalEvaluacion(Request $request){
        $request->EvalView = 1;
        $request->Nombre = 'Formulario de evaluacion ambiental';
        return $this->ShowModalAuditoria($request);
    }

    public function ShowModalAuditoria(Request $request){

        $EvalActual = Session::get('EvalActual');

        if($request->Id > 0){
            $request->Url = route('tabDocs-modificar');
            $Info = Documento::find($request->Id);
        }else{
            $Info = new Documento();
            $request->Url = route('tabAuditoria-guardar');
        }

        if(isset($request->EvalView)){
            $TiposDoc = proyectoCont::listaTipoDocumentos("EVALUACION_OTROS");
        }else{
            $TiposDoc = self::GetTipoDocsAuditoria($EvalActual->CATE_ID);
            $request->Nombre = 'Formulario de documentos auditorias';
        }

        Session::put('Vista','main.proyectos.detalle-tabs.auditoria.item-auditoria');
        return view('main.proyectos.detalle-tabs.auditoria.modal', compact('TiposDoc','Info', 'EvalActual', 'request'));
    }

    public  static function listaDocumentos($tablaReferencia, $id, $tipo = 'tipd_nombre'){

        return Documento::join('evaluacion as e', 'e.eval_id', 'documento.eval_id')
        ->join('categorizacion as c', 'c.cate_id', 'e.cate_id')->join('tipo_documento as td', 'td.tipd_id', 'documento.tipd_id')
        ->leftjoin('prestadores_servicios_ambientales', 'documento.ID_PRESTADOR', 'prestadores_servicios_ambientales.id')
        ->where('e.proy_id', $id)->where('td.TABLA_REFERENCIA', $tablaReferencia)->get(['documento.*', DB::raw( $tipo . ' as tipo')])->where('DOCU_ESTADO', 1);
    }

    public static function GetTipoDocsAuditoria($IdCate, $tablaReferencia = 'AUDITORIA', $categoria = 8){
        if($IdCate == $categoria){
            return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $categoria)->where('TABLA_REFERENCIA', $tablaReferencia)
            ->where('TIPD_TIPO','INTERNO')->orderBy('TIPD_NOMBRE')->select('TIPD_ID','TIPD_NOMBRE')->get();
        }

        return [];

    }

    public function EditarDocumento(Request $request){
        $Doc = Documento::find($request->IdDoc);
        $Doc->DOCU_NOTA =  $request->DOCU_NOTA;
        $Doc->DOCU_PLAZO = $request->DOCU_PLAZO;
        $Doc->TIPD_ID = $request->TIPD_ID;
        $Doc->ID_PRESTADOR = $request->id;

        if(isset($request->DOCU_ADJUNTO)){
            $Doc->ESTD_ID = 2;
            $Doc->DOCU_ADJUNTO = SaveDoc($request->DOCU_ADJUNTO, $request->PROY_ID, 'DOCUMENTOS');
            $Doc->DOCU_MIGRADO = 0;
        }

        if(isset($request->checkFirmaElectronica)) {
            $Doc->FIRMA_ELECTRONICA = 1;
        }

        $Doc->save();

        $item = Documento::where('documento.DOCU_ID', $request->IdDoc)
        ->join('evaluacion','evaluacion.EVAL_ID', 'documento.EVAL_ID')->join('categorizacion', 'categorizacion.CATE_ID', 'evaluacion.CATE_ID')
        ->join('tipo_documento', 'tipo_documento.TIPD_ID', 'documento.TIPD_ID')
        ->leftjoin('prestadores_servicios_ambientales', 'prestadores_servicios_ambientales.id', 'documento.ID_PRESTADOR')
        ->select('documento.created_at', 'CATE_NOMBRE', 'DOCU_NOTA', 'TIPD_NOMBRE', 'DOCU_ADJUNTO',
        'documento.DOCU_ID', 'NOMBRE', 'documento.EVAL_ID', 'TIPD_NOMBRE as tipo')->orderBy('documento.created_at', 'desc')->first();

        return view( Session::get('Vista') , compact('item'));
    }


    public function GuardarDocsAuditoria(Request $request){

        $this->MakeProcess($request->PROY_ID, $request);
        $item = self::GetRegistrodeDocumentosTabla_Referencia('AUDITORIA', Session::get('EvalActual')['PROY_ID'])[0];
        $baseUrl = Session::get('url_docs') . '/PROYECTOS';//Aqui
        return view('main.proyectos.detalle-tabs.auditoria.item-auditoria', compact('item','baseUrl'));
    }

    public function GuardarDocsEntrada(Request $request){

        //return DB::transaction(function() use ($request){

            $Info = $this->MakeProcess($request->PROY_ID, $request, true);
            $item = proyectoCont::GetDocsTab('ENTRADA', Session::get('EvalActual')['PROY_ID'])
            ->where('DOCU_ID', $Info->DOCU_ID)->first();
            return view('main.proyectos.detalle-tabs.documentos.item-documentosE', compact('item'));

        //});
    }

    public function GuardarDocsSalida(Request $request) {

        //return DB::transaction(function() use ($request){

            $Info = $this->MakeProcess($request->PROY_ID, $request, true, true);
            $item = proyectoCont::GetDocsTab('SALIDA', Session::get('EvalActual')['PROY_ID'])
            ->where('DOCU_ID', $Info->DOCU_ID)->first();
            return view('main.proyectos.detalle-tabs.documentos.item-documentosS', compact('item'));

        //});
    }

    private function MakeProcess($IdProyecto, $request, $SaveHistorial = false, $DocEntrada = false) {

        $TipoDoc = TipoDocumento::find($request->TIPD_ID);
        $Prestador = PrestadorServicios::find($request->id);//Aqui

        if(isset($request->DOCU_ADJUNTO)){
            $request->rutaArchivo = SaveDoc($request->DOCU_ADJUNTO, $IdProyecto, 'DOCUMENTOS') ;
        }else{
            $request->rutaArchivo = 0;
        }


        $documento = new Documento();

        $Info = $this->GuardarProceso($documento, $request, $DocEntrada, $TipoDoc, $Prestador);//Aqui
        $Referencia = $Info->REFE_ID;

        if(Session::get('ACTI_ID') != 0 && $SaveHistorial) {
            histoActividadController::RegistroActividad(Session::get('TECN_ID'), Session::get('ACTI_ID'), $request->EVAL_ID, $request->DOCU_NOTA, $Referencia);
            histoActividadController::ActividadEvaluacion($request->EVAL_ID, Session::get('ACTI_ID'));
        }

        if(!isset($request->NoMail)){
            $this->EmailIngresoDocumento($IdProyecto, $TipoDoc->TIPD_NOMBRE, $Info->DOCU_ADJUNTO, $documento->TIPD_ID, $documento->EVAL_ID, $documento->DOCU_ID);
        }

        return $Info;
    }

    private function GuardarProceso($documento, $request, $DocEntrada, $TipoDoc) { //Aqui

        $Referencia = self::GetObtenerIdTablaDeReferencia($TipoDoc->TABLA_REFERENCIA, $request->EVAL_ID);
        Log::info($request);
        $documento->TIPD_ID = $request->TIPD_ID;
        $documento->EVAL_ID = $request->EVAL_ID;
        $documento->DOCU_NOTA = $request->DOCU_NOTA;
        $documento->DOCU_ESTADO = 1;
        $documento->DOCU_ADJUNTO = $request->rutaArchivo;
        $documento->ID_PRESTADOR = $request->id; //Aqui
        $documento->DOCU_PLAZO = $request->DOCU_PLAZO;
        $documento->REFE_ID = (isset($Referencia->OBSE_ID) ? $Referencia->OBSE_ID : 0);


        if($DocEntrada && $documento->DOCU_ADJUNTO !=0) {
            $documento->ESTD_ID = 2;
            $documento->ESTD_FECHA = date('Y-m-d H:i:s');
        }


        if(isset($request->checkFirmaElectronica)) {
            $documento->FIRMA_ELECTRONICA = 1;
        }


        $documento->save();

        Session::put('ACTI_ID', $TipoDoc->ACTI_ID);

        return $documento;
    }


    public static function GetObtenerIdTablaDeReferencia($TablaReferencia, $IdEValuacion) {
        try{

            switch($TablaReferencia){
                case 'OBSERVACIONES':
                    return Observacion::where('OBSE_ACTIVO', 1)->where('EVAL_ID', $IdEValuacion)->first();
                case 'SOLICITUD_FIANZA':
                    return SolicitudFianza::where('SOLF_APROBADA', 1)->where('EVAL_ID', $IdEValuacion)->first();
                default:
                    return 0;
            }

        } catch(Exception $error) {
            return 0;
        }
    }


    public static function GetRegistrodeDocumentosTabla_Referencia($Tipo, $IdProyecto) {

        return Documento::where('DOCU_ESTADO',1)->where('TABLA_REFERENCIA', $Tipo)->where('proy_id', $IdProyecto)
        ->join('evaluacion','evaluacion.EVAL_ID','documento.EVAL_ID')->join('categorizacion', 'categorizacion.cate_id', 'evaluacion.cate_id')
        ->join('tipo_documento','tipo_documento.TIPD_ID','documento.TIPD_ID')
        ->select('documento.DOCU_ID','CATE_NOMBRE','TIPD_NOMBRE','documento.created_at', 'DOCU_NOTA')->orderBy('documento.created_at', 'desc')->get();
    }


    public static function EmailParaAprobar($IdProyecto, $TipoDoc, $UrlDoc, $IdEval, $IdDoc) {

        try{

            $Template = histoActividadController::GetTemplateEmail(4);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;
            $info = histoActividadController::GetEmailByIdEntidad($IdProyecto);

            $Email = Parametro::find(6)->PARA_VALOR;
            $PAmbiental = Parametro::find(7)->PARA_VALOR;
            // $Url = Parametro::find(3)->PARA_VALOR;

            $Url = Session::get('url_docs'). $UrlDoc;
            $UrlReplace = str_replace('/','-', $Url);
            $UrlDoc = route('descargar.descargarFile', [$IdEval, $UrlReplace, $IdDoc, "$info->USUA_LOGIN-$Email"]);

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#PROYECTO", "#SECTOR", "#DESCRIPCION", "#TIPONOTA", "#URLDOCUMENTO", "#URLPLATAFORMA_AMBIENTAL", "#ANIO"],
            [$info->PROY_IDENTIFICADOR, $info->PROY_NOMBRE, $info->SECT_NOMBRE, $info->PROY_DESCRIPCION, $TipoDoc, $UrlDoc, $PAmbiental, $info->PROY_ANIOIDENTIFICADOR],$TemplateCuerpo);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);
            EnviarCorreo($Email, $Asunto, $TemplateHtml);

        }catch(Exception $ex){ }
    }

    private function EmailIngresoDocumento($IdProyecto, $TipoDoc, $UrlDoc, $IdTipoDoc, $IdEval, $IdDoc){
        try{

            $Template = histoActividadController::GetTemplateEmail(7);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;
            $info = histoActividadController::GetEmailByIdEntidad($IdProyecto);
            $Emails = avisoNotiController::GetEmailOfTecnicoByProyecto($IdProyecto);

            if(in_array( $IdTipoDoc,[13,36,4,2])){
                $Emails[] = Parametro::find(6)->PARA_VALOR;
            }

            if(in_array( $IdTipoDoc,[14,39])){
                $Emails[] = Parametro::find(16)->PARA_VALOR;
            }

            $PAmbiental = Parametro::find(7)->PARA_VALOR;
            // $Url = Parametro::find(3)->PARA_VALOR;
            $correos = $Emails;
            $correos[] = $info->USUA_LOGIN;
            $correos = implode('-', $correos);

            $Url = $UrlDoc;
            $UrlReplace = str_replace('/','-', $Url);
            $UrlDoc = route('descargar.descargarFile', [$IdEval, $UrlReplace, $IdDoc, $correos]);

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#ANIO", "#PROYECTO", "#SECTOR", "#DESCRIPCION", "#TIPO_DOCUMENTO_INGRESO", "#URLDOCUMENTO", "#URLPLATAFORMA_AMBIENTAL", "#INICIALIDENTIFICADOR"],
            [$info->PROY_IDENTIFICADOR,$info->PROY_ANIOIDENTIFICADOR,$info->PROY_NOMBRE, $info->SECT_NOMBRE, $info->PROY_DESCRIPCION, $TipoDoc, $UrlDoc, $PAmbiental,$info->PROY_INICIALIDENTIFICADOR],$TemplateCuerpo);//Aqui

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);

            EnviarCorreo($Emails, $Asunto, $TemplateHtml);

        }catch(Exception $ex){ }
    }

    public function EliminarDocumento(Request $request) {
        Documento::where('DOCU_ID', $request->IdDocumento)->where('DOCU_ESTADO', 1)->update(['DOCU_ESTADO' => 0]);
    }


    //MODULO GENERADOR DE DOCUMENTOS VARIOS

    public function documentosVariosIndex() {

        $usuario = Session::get('id_usuario');

        $documentos = $this->getDocumentosQR($usuario);
        $Pagina = 1;
        return view('main.documentos-varios.index' , compact('documentos', 'Pagina'));

    }


    public function documentosVariosIndexTodos() {


        $documentos = $this->getDocumentosQR(0);
        $Pagina = 1;
        return view('main.documentos-varios.index' , compact('documentos', 'Pagina'));
    }



    public function getDocumentosQR($usuario) {

        if($usuario != 0){
            return DB::select("select dv.*,td.* from documentos_varios dv join tipo_documento td ON dv.TIPD_ID = td.TIPD_ID WHERE dv.USUA_ID = ?", [$usuario]);
        }else{

            return DB::select("select dv.*,td.* from documentos_varios dv join tipo_documento td ON dv.TIPD_ID = td.TIPD_ID");

        }

    }


    public function showModalQR() {

        $tiposDocumentos = TipoDocumento::where('TIPD_TIPO', 'VARIOS')->select('TIPD_ID', 'TIPD_NOMBRE')->get();

        return view('main.documentos-varios.modal' , compact('tiposDocumentos'));
    }



    public function showModalQREditar($idDocumentoEditar) {

        $documento = DocumentosVarios::where('DOCVAR_ID', $idDocumentoEditar)->join('tipo_documento', 'tipo_documento.TIPD_ID', 'documentos_varios.TIPD_ID')->select('documentos_varios.*','tipo_documento.*')->first();
        $tiposDocumentos = TipoDocumento::where('TIPD_TIPO', 'VARIOS')->select('TIPD_ID', 'TIPD_NOMBRE')->get();
        return view('main.documentos-varios.modal-editar' , compact('tiposDocumentos','documento'));
    }



    public function guardarDocumentoQR(Request $request) {

        $documentosVarios = new DocumentosVarios();

        if(isset($request->DOCVAR_ADJUNTO)) {
            try{
                $extension = explode('.', $_FILES['DOCVAR_ADJUNTO']['name'])[1];
            }catch(Exception $ex){
                $extension = $request->file('DOCVAR_ADJUNTO')->extension();
            }

            $nombreArchivo = $this->SubirArchivo($request, $extension);
        }else{
            $nombreArchivo = 0;
        }

        if(isset($request->checkAprobado)) {
            $documentosVarios->DOCVAR_ELABORADO = 1;
        }

        $documentosVarios->DOCVAR_NOMBREDOC = $request->DOCVAR_NOMBREDOC;
        $documentosVarios->TIPD_ID = $request->TIPD_ID;
        $documentosVarios->USUA_ID = Session::get('id_usuario');
        $documentosVarios->DOCVAR_ESTADO = 1;
        $documentosVarios->DOCVAR_FECHA = Carbon::now();
        $documentosVarios->DOCVAR_ADJUNTO = $nombreArchivo;
        $documentosVarios->DOCVAR_NOTA = $request->DOCVAR_NOTA;

        $documentosVarios->save();


    }

    public function EditarDocumenteQR(Request $request){

        $documentoEditar =  DocumentosVarios::where('DOCVAR_ID', $request->DOCVAR_ID)->first();

        if(isset($request->DOCVAR_ADJUNTO)) {
            try{
                $extension = explode('.', $_FILES['DOCVAR_ADJUNTO']['name'])[1];
            }catch(Exception $ex){
                $extension = $request->file('DOCVAR_ADJUNTO')->extension();
            }

            $nombreArchivo = $this->SubirArchivo($request, $extension);
        }else{
            $nombreArchivo = 0;
        }


        if(isset($request->checkAprobado)) {
            $documentoEditar->DOCVAR_ELABORADO = 1;
        }


        $documentoEditar->DOCVAR_NOMBREDOC = $request->DOCVAR_NOMBREDOC;
        $documentoEditar->TIPD_ID = $request->TIPD_ID;
        $documentoEditar->DOCVAR_ADJUNTO = $nombreArchivo;
        $documentoEditar->DOCVAR_NOTA = $request->DOCVAR_NOTA;

        $documentoEditar->save();

    }


    private function SubirArchivo($Data, $extension) {

        $Carpeta = 'DOCUMENTOSVARIOS';
        /*$url = Storage::disk('s3')->put($carpeta, $Data->DOCVAR_ADJUNTO, ['extension' => ".$extension"]);
        return  str_replace('DOCUMENTOSVARIOS', '',  $url);*/

        return  SaveDoc($Data->DOCVAR_ADJUNTO, 0 , $Carpeta);

    }


    public function verDocumento($idDocumento) {

        $resultado = DocumentosVarios::where('DOCVAR_ID',$idDocumento)->first();

       // $urlArchivo = Storage::disk('s3')->temporaryUrl( "DOCUMENTOSVARIOS$resultado->DOCVAR_ADJUNTO",'+20 minutes');
        $urlArchivo = obtenerDocumentoBucketGoogle("DOCUMENTOSVARIOS$resultado->DOCVAR_ADJUNTO");


        return Redirect::to($urlArchivo);

    }

    public function visualizadorDocumentoVarios($idDocumentoVario) {

        $documento = DocumentosVarios::where('DOCVAR_ID', $idDocumentoVario)->join('tipo_documento', 'tipo_documento.TIPD_ID', 'documentos_varios.TIPD_ID')->select('documentos_varios.*','tipo_documento.*')->first();


        if($documento->DOCVAR_ADJUNTO == 0) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";
        }else{

            $carpeta = 'DOCUMENTOSVARIOS';

            //$urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$documento->DOCVAR_ADJUNTO", '+20 minutes');
            $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$documento->DOCVAR_ADJUNTO");

        }

        return view('main.documentos-varios.visualizadorDocumentos-varios', compact('documento', 'urlDocumento'));

    }

    public function loadModalConfigDocu($docuId) {

        $documento = Documento::where('DOCU_ID', $docuId)->select('documento.*')->first();
        $estadoDocumentos = EstadoDocumento::all();

       return view('main.proyectos.detalle-tabs.documentos.configurar_documentos', compact('documento', 'estadoDocumentos'));

    }


    public function saveConfigDocu(Request $request) {

        $documentoModificar = Documento::where('DOCU_ID', $request->DOCU_ID)->select('documento.*')->first();

        $correspondencia = '';

        if($request->COD_CORRESPONDENCIA == '') {
              $correspondencia = null;
        } else {
           $correspondencia = $request->COD_CORRESPONDENCIA;
        }


        $documentoModificar->ESTD_ID = $request->ESTD_ID;
        $documentoModificar->DOCU_ESTADO= $request->DOCU_ESTADO;
        $documentoModificar->COD_CORRESPONDENCIA = $correspondencia;
        $documentoModificar->save();

    }

}
