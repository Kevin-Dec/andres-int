<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarTitulares;
use App\Models\ConfirmaDocumento;
use App\Models\ConsultaPublica;
use App\Models\Departamentos;
use App\Models\Documento;
use App\Models\Evaluacion;
use App\Models\Observacion;
use App\Models\Parametro;
use App\Models\Proyecto;
use App\Models\SolicitudFianza;
use App\Models\Titular_Datos;
use App\Models\Titular_Estado;
use App\Models\Titulares;
use App\Models\Usuario;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use League\CommonMark\Node\Block\Document;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Models\LogVisualizacionTitular;

class titularCont extends Controller
{
    private $InfoDoc;

    public function index()
    {
        $data_req = $this->GetRegistros();
        $user = Session::get("id_usuario");
        return view('main.titulares.index', compact('data_req','user'));
    }

    public function DescargarFile($Evaluacion, $Url, $IdDoc, $Email, $confirmacion = 0, $tipo = 'docu'){
        if($confirmacion){

            $url = $this->UrlDocumento($Url, $IdDoc);
            return redirect($url);
        }
        return view('main.titulares.descargar-file', compact('Evaluacion', 'Url', 'IdDoc','Email', 'tipo'));
    }




            private function UrlDocumento($url, $documento, $tipoDocumento = 'docu'){

                $TipoDoc = explode('-', $url);
                $Url = str_replace('-','/',$url);
                $migrado = explode('_', $Url);
                $Url = $migrado[0];

                try{
                    switch($TipoDoc[2]){
                        case 'DOCUMENTOS';
                            $this->InfoDoc = Documento::find($documento);
                            break;
                        case 'RESOLUCIONES';
                            $this->InfoDoc = Evaluacion::where('eval_id', $documento)
                            ->join('tipo_respuesta as tr', 'tr.TIPR_ID', 'evaluacion.TIPR_ID')
                            ->select('EVAL_FECHAESTADODOCUMENTO AS ESTD_FECHA', 'EVAL_MIGRADO AS DOCU_MIGRADO',
                            DB::raw('concat(TIPR_RESPUESTA, ": ", EVAL_NOTA) as DOCU_NOTA'), DB::raw('"RESOLUCION_DEL_PROYECTO" as DOCU_NOMBRE'))->first();
                            break;
                        case 'FIANZAS':
                            $this->InfoDoc = SolicitudFianza::where('solf_id', $documento)->select('SOLF_NOTAS as DOCU_NOTA', 'SOLF_FESTADODOC AS ESTD_FECHA', 'SOLF_MIGRADA AS DOCU_MIGRADO')->first();
                            $this->InfoDoc->DOCU_NOMBRE = ($tipoDocumento == 'solf' ? 'NOTA_SOLICITUD_DE_FIANZA' : 'NOTA_CORRECCION_DE_FIANZA');
                            break;
                        case 'CONSULTA_PUBLICA':
                        case 'CONSULTAPUBLICA':
                            $this->InfoDoc = ConsultaPublica::where('conp_id', $documento)->select('CONP_FESTADODOC as ESTD_FECHA', 'CONP_MIGRADO as DOCU_MIGRADO', 'CONP_ADJUNTO',
                            DB::raw('concat("Tipo de consulta publica ", CONP_TIPO , ": " , CONP_NOTAS) as DOCU_NOTA'), DB::raw('"NOTA_DE_CONSULTA_PUBLICA" as DOCU_NOMBRE'))->first();
                            $Url = $this->InfoDoc->CONP_ADJUNTO;
                            break;
                        case 'OBSERVACIONES':
                            $this->InfoDoc = Observacion::where('obse_id', $documento)
                            ->join('tipo_observacion as tp', 'tp.tipo_id', 'observacion.tipo_id')->select(DB::raw('concat(TIPO_OBSERVACION , ": " , OBSE_NOTAS) AS DOCU_NOTA'),
                            'OBSE_FESTADO AS ESTD_FECHA', DB::raw('"NOTA_DE_OBSERVACIONES" as DOCU_NOMBRE'), 'OBSE_MIGRADO AS DOCU_MIGRADO')->first();
                        }
                }catch(Exception $ex){
                    $this->InfoDoc = Documento::find($documento);
                }

                Session::put('url_docs', Parametro::find(3)->PARA_VALOR);

                // --- CORRECCIÓN AQUÍ ---
                try {
                    // Intentamos generar la URL firmada (Funcionará en Producción)
                    return DocMigrado($Url, $this->InfoDoc->DOCU_MIGRADO ?? 0);
                } catch (\Throwable $e) {
                    // Si falla (en Desarrollo por falta de credenciales JSON), retornamos un link falso
                    // para que el proceso de guardado en base de datos continúe sin error.
                    Log::error("Error local generando URL: " . $e->getMessage());
                    return '#'; 
                }
                // -----------------------
            }

    /* private function UrlDocumento($url, $documento, $tipoDocumento = 'docu'){

        $TipoDoc = explode('-', $url);
        $Url = str_replace('-','/',$url);
        $migrado = explode('_', $Url);
        $Url = $migrado[0];

        try{
            switch($TipoDoc[2]){
                case 'DOCUMENTOS';
                    $this->InfoDoc = Documento::find($documento);
                    break;
                case 'RESOLUCIONES';
                    $this->InfoDoc = Evaluacion::where('eval_id', $documento)
                    ->join('tipo_respuesta as tr', 'tr.TIPR_ID', 'evaluacion.TIPR_ID')
                    ->select('EVAL_FECHAESTADODOCUMENTO AS ESTD_FECHA', 'EVAL_MIGRADO AS DOCU_MIGRADO',
                    DB::raw('concat(TIPR_RESPUESTA, ": ", EVAL_NOTA) as DOCU_NOTA'), DB::raw('"RESOLUCION_DEL_PROYECTO" as DOCU_NOMBRE'))->first();
                    break;
                case 'FIANZAS':
                    $this->InfoDoc = SolicitudFianza::where('solf_id', $documento)->select('SOLF_NOTAS as DOCU_NOTA', 'SOLF_FESTADODOC AS ESTD_FECHA', 'SOLF_MIGRADA AS DOCU_MIGRADO')->first();
                    $this->InfoDoc->DOCU_NOMBRE = ($tipoDocumento == 'solf' ? 'NOTA_SOLICITUD_DE_FIANZA' : 'NOTA_CORRECCION_DE_FIANZA');
                    break;
                case 'CONSULTA_PUBLICA':
                case 'CONSULTAPUBLICA':
                    $this->InfoDoc = ConsultaPublica::where('conp_id', $documento)->select('CONP_FESTADODOC as ESTD_FECHA', 'CONP_MIGRADO as DOCU_MIGRADO', 'CONP_ADJUNTO',
                    DB::raw('concat("Tipo de consulta publica ", CONP_TIPO , ": " , CONP_NOTAS) as DOCU_NOTA'), DB::raw('"NOTA_DE_CONSULTA_PUBLICA" as DOCU_NOMBRE'))->first();
                    $Url = $this->InfoDoc->CONP_ADJUNTO;
                    break;
                case 'OBSERVACIONES':
                    $this->InfoDoc = Observacion::where('obse_id', $documento)
                    ->join('tipo_observacion as tp', 'tp.tipo_id', 'observacion.tipo_id')->select(DB::raw('concat(TIPO_OBSERVACION , ": " , OBSE_NOTAS) AS DOCU_NOTA'),
                    'OBSE_FESTADO AS ESTD_FECHA', DB::raw('"NOTA_DE_OBSERVACIONES" as DOCU_NOMBRE'), 'OBSE_MIGRADO AS DOCU_MIGRADO')->first();
            }
        }catch(Exception $ex){
            $this->InfoDoc = Documento::find($documento);
        }

        Session::put('url_docs', Parametro::find(3)->PARA_VALOR);
        return DocMigrado($Url, $this->InfoDoc->DOCU_MIGRADO ?? 0);
    } */




public function GuardarProceso(Request $request){
    // 1. Obtener URL Real
    $Url = $this->UrlDocumento($request->Url, $request->IdDocumento, $request->tipoDocumento);
    $FechaHoraActual = date('Y-m-d H:i:s');

    // 2. Guardar en ConfirmaDocumento (Acuse de recibo legal)
    $doc = new ConfirmaDocumento();
    $doc->COND_FLECTURA = $FechaHoraActual;
    $doc->DOCU_ID = $request->IdDocumento;
    $doc->COND_TIPO = 'DUI';
    $doc->COND_NOMBRE = $request->nombre;
    $doc->COND_DOCUMENTO = $request->dui;
    $doc->COND_IPADDRESS = $request->ip();
    $doc->COND_COMFIRMLECTURA = 1;
    $doc->COND_COORDENADAS = '0,0,1';
    $doc->COND_URLDOC = $Url;
    $doc->COND_CORREOENVIADO = $request->mail;
    $doc->save();

    // 3. Guardar en la Nueva Tabla de Bitácora (LogVisualizacionTitular)
    try {
        $log = new LogVisualizacionTitular();
        $log->DOCU_ID     = $request->IdDocumento;
        $log->EVAL_ID     = $request->evaluacion;
        $log->LOGV_NOMBRE = $request->nombre;
        $log->LOGV_DUI    = $request->dui;
        $log->LOGV_FECHA  = $FechaHoraActual;
        $log->LOGV_IP     = $request->ip();
        $log->save();
    } catch (\Exception $e) {
        Log::error("Error guardando bitácora de visualización titular: " . $e->getMessage());
    }

    // 4. Definir la variable $Nota (RESTAURADA)
    $Nota = "Se confirma que el documento avisado por correo electrónico fue notificado y recibido por : " . $doc->COND_NOMBRE . "con número de documento: " . $doc->COND_DOCUMENTO . " con fecha de notificación: " . $doc->COND_FLECTURA . " y notificado a los correos: ". $request->mail;

    // 5. Envío de Correo
    $this->MailLecturaDoc($request->mail, $request->evaluacion, $this->InfoDoc, $request->nombre, $doc->COND_TIPO, $doc->COND_FLECTURA, $doc->COND_DOCUMENTO);

    // 6. Guardar en Historial General (RESTAURADO)
    // Nota: Corregí "$request->documento" por "$request->IdDocumento" ya que en tu formulario el input se llama "IdDocumento"
    histoActividadController::RegistroActividad(308, 58, $request->evaluacion, $Nota, $doc->COND_FLECTURA, $request->IdDocumento);

    return $Url;
}

    /* public function GuardarProceso(Request $request){
        $Url = $this->UrlDocumento($request->Url, $request->IdDocumento, $request->tipoDocumento);

        $doc = new ConfirmaDocumento();
        $doc->COND_FLECTURA = date('Y-m-d H:i:s');
        $doc->DOCU_ID = $request->IdDocumento;
        $doc->COND_TIPO = 'DUI';
        $doc->COND_NOMBRE = $request->nombre;
        $doc->COND_DOCUMENTO = $request->dui;
        $doc->COND_IPADDRESS = $request->ip();
        $doc->COND_COMFIRMLECTURA = 1;
        $doc->COND_COORDENADAS = '0,0,1';
        $doc->COND_URLDOC = $Url;
        $doc->COND_CORREOENVIADO = $request->mail;
        $doc->save();

        $Nota = "Se confirma que el documento avisado por correo electrónico fue notificado y recibido por : " . $doc->COND_NOMBRE . "con número de documento: " . $doc->COND_DOCUMENTO . " con fecha de notificación: " . $doc->COND_FLECTURA . " y notificado a los correos: ". $request->mail;
        $this->MailLecturaDoc($request->mail, $request->evaluacion, $this->InfoDoc, $request->nombre, $doc->COND_TIPO, $doc->COND_FLECTURA, $doc->COND_DOCUMENTO);
        histoActividadController::RegistroActividad( 308, 58, $request->evaluacion, $Nota, $doc->COND_FLECTURA, $request->documento);

        return $Url;
    } */

    private function MailLecturaDoc($EmailDoc, $IdEval, $InfoDoc, $Nombre, $TipoDoc, $Fecha, $Doc) {
        try{

            $MainTemplate = histoActividadController::GetTemplateEmail(32);
            $Mails = explode('-', $EmailDoc);
            $ventanilla = Parametro::find(22)->PARA_VALOR;
            $Mails[] = $ventanilla;

            $Info = Proyecto::where('EVAL_ID', $IdEval)->join('evaluacion as e', 'e.PROY_ID', 'proyecto.PROY_ID')
            ->select('PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','PROY_NOMBRE')->first();

            $Template = str_replace(['#IDENTIFICADOR', '#ANIO', '#NOMBRE_PROYECTO', '#NOMBRE_DOCUMENTO','#FECHA_AVISO', '#NOTA', '#NOMBRE', '#TIPO_DOCUMENTO','#DOCUMENTO', '#FECHA_LECTURA'],
            [$Info->PROY_IDENTIFICADOR, $Info->PROY_ANIOIDENTIFICADOR, $Info->PROY_NOMBRE, $InfoDoc->DOCU_NOMBRE, $InfoDoc->ESTD_FECHA, $InfoDoc->DOCU_NOTA, $Nombre, $TipoDoc, $Doc,$Fecha], $MainTemplate->FORC_FORMATO);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$Template, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);
            EnviarCorreo($Mails, $MainTemplate->FORC_ASUNTO, $TemplateHtml, false);
        }catch(Exception $ex){  }
    }

    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = $this->GetRegistros($query);
        $user = Session::get("id_usuario");
        return view('main.titulares.data', compact('data_req','user'));

    }

    private function GetRegistros($query= ''){

        $data =  Titulares::
        join('titular_estado','titular_estado.TITE_ID','titular.TITE_ID')->join('usuario as us','us.USUA_ID','titular.USUA_CREACION')->leftjoin('usuario as USEA','USEA.USUA_ID','titular.USUA_ASIGNACION')
        ->join('municipio','municipio.MUNI_ID','titular.MUNI_ID')->join('departamento','departamento.DEPA_ID','municipio.DEPA_ID')
        ->join('tipo_titular','TIPT_ID','titular.TIPE_ID')->select('titular.TITU_ID','TITU_ITEM_VUC','TITU_DOT','TITU_REGISTRO_DOT','TITU_NOMBRE', 'TITU_NIT', 'TITU_DUI','titular.TITE_ID',
        'DEPA_NOMBRE','MUNI_NOMBRE','us.USUA_LOGIN','USEA.USUA_LOGIN AS USUA_ASIGNACION','TITE_ESTILO','TITE_NOMBRE','TIPT_NOMBRE', 'TITU_DIRECCION', 'titular.FECHA_CREACION', 'titular.FECHA_UPDATE')->orderBy('TITU_ID', 'desc')->orderBy('FECHA_UPDATE', 'desc');
        if($query){
           $data = $data->where('TITU_NOMBRE', 'LIKE',"%$query%")
            ->orWhere('TITU_NIT', 'LIKE',"%$query%")->orWhere('TITE_NOMBRE', 'LIKE',"%$query%")->orWhere('us.USUA_LOGIN', 'LIKE',"%$query%");
        }

        return $data->paginate(15)->withPath(route('titulares.buscador', [$query]));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function detalle($id)
    {
        // 1. Obtener el titular principal con sus relaciones.
        // Se usa findOrFail para abortar automáticamente con un 404 si no se encuentra.
        $data_req = Titulares::with([
            'estado', 
            'usuario' => function($query) { $query->select('USUA_ID', 'USUA_LOGIN'); },
            'municipios.departamentos', 
            'tipo_titular', 
            'relacion_titular'
        ])->findOrFail($id);

        // 2. Obtener los datos de contacto asociados al titular.
       $Contactos = Titular_Datos::with('tipo_titular_datos')
        ->where('TITU_ID', $id)
        ->where('ESTADO', 1)
        ->orderBy('fecha_insert', 'desc') // <--- AGREGA ESTA LÍNEA
        ->get();

        // 3. Inicializar variables para las URLs de documentos y el manejo de errores.
        $documentUrls = [];
        $errorDocumentos = null;

        // 4. Intentar generar todas las URLs de los documentos.
        try {
            // Documentos del titular principal.
            if ($data_req->TITU_ADJUNTO_DUI) {
                $documentUrls['titular_dui'] = DocMigrado("{$data_req->TITU_ID}/{$data_req->TITU_ADJUNTO_DUI}", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular', $data_req->TITU_ITEM_VUC);
            }
            if ($data_req->TITU_NITADJUNTO) {
                $documentUrls['titular_nit'] = DocMigrado("{$data_req->TITU_ID}/{$data_req->TITU_NITADJUNTO}", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular', $data_req->TITU_ITEM_VUC);
            }
            if ($data_req->TITU_ADJUNTO_PASAPORTE) {
                $documentUrls['titular_pasaporte'] = DocMigrado("{$data_req->TITU_ID}/{$data_req->TITU_ADJUNTO_PASAPORTE}", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular', $data_req->TITU_ITEM_VUC);
            }
            if ($data_req->TITU_ADJUNTO_ESCRITURA) {
                $documentUrls['titular_escritura'] = DocMigrado("{$data_req->TITU_ID}/{$data_req->TITU_ADJUNTO_ESCRITURA}", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular', $data_req->TITU_ITEM_VUC);
            }
            if ($data_req->TITU_MODIFICACION) {
                $documentUrls['titular_modificacion'] = DocMigrado("{$data_req->TITU_ID}/{$data_req->TITU_MODIFICACION}", $data_req->TITU_MIGRADO, 'ENTIDADES/', 'docs-titular', $data_req->TITU_ITEM_VUC);
            }

            // Documentos de los contactos asociados
            foreach ($Contactos as $index => $contacto) {
                if ($contacto->TITD_ADJUNTO_DUI) {
                    $key = $contacto->TEMPORAL_ID ? "temporal_{$contacto->TEMPORAL_ID}_dui" : "contacto_{$contacto->TITD_ID}_dui";
                    $documentUrls[$key] = route('obtener.documentosTitularesAWS', ['IdTitular' => $data_req->TITU_ID, 'urlArchivo' => $contacto->TITD_ADJUNTO_DUI]);
                }
                if ($contacto->TITD_ADJUNTO_LEYCREACION) {
                    $key = $contacto->TEMPORAL_ID ? "temporal_{$contacto->TEMPORAL_ID}_ley" : "contacto_{$contacto->TITD_ID}_ley";
                    $documentUrls[$key] = route('obtener.documentosTitularesAWS', ['IdTitular' => $data_req->TITU_ID, 'urlArchivo' => $contacto->TITD_ADJUNTO_LEYCREACION]);
                }
                // ... Añadir aquí el resto de documentos de contacto (NIT, Credencial, etc.) siguiendo el mismo patrón
            }

        } catch (\Exception $e) {
            // 5. Capturar la excepción (ej. archivo de credenciales no encontrado).
            if (app()->isLocal()) {
                // En entorno local, no queremos que la página se rompa.
                Log::warning("ENTORNO LOCAL: No se pudieron generar las URLs de los documentos para el titular ID {$id}. Error: " . $e->getMessage());
                $errorDocumentos = 'Los documentos no están disponibles en este entorno de desarrollo.';
            } else {
                // En producción, es un error grave. Lánzalo para que los sistemas de monitoreo lo capturen.
                throw $e;
            }
        }
        
        $baseUrl = Session::get('url_docs') . '/ENTIDADES/' . $data_req->TITU_ID;
        
        // 6. Devolver la vista con todos los datos necesarios.
        return view('main.titulares.detalle', compact(
            'data_req', 
            'Contactos', 
            'baseUrl', 
            'documentUrls', 
            'errorDocumentos'
        ));
    }

    // redireccionamiento AWS documentos titular
    public function UrlDocumentoTitular($IdTitular,$urlArchivo) {

        Log::info($urlArchivo);

        $carpeta = 'ENTIDADES/';

       // $urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$IdTitular/$urlArchivo", '+20 minutes');
       $urlDocumento = obtenerDocumentoBucketGoogle($carpeta . $IdTitular . '/' . $urlArchivo);

        return Redirect::to($urlDocumento);

    }

    private function EnviarCorreo($IdTitular, $Estado, $Mensaje, $Comentario){
        try{
            if($Estado == "Invalido"){
                    $Template = histoActividadController::GetTemplateEmail(40)->FORC_FORMATO;
                    $templateAsunto = histoActividadController::GetTemplateEmail(40)->FORC_ASUNTO;
                    $Correos = Titulares::where('titular.TITU_ID', $IdTitular)->where('TITDA_ID', 1)->join('titular_datos', 'titular_datos.TITU_ID','titular.TITU_ID')
                    ->join('usuario','USUA_ID', 'USUA_CREACION')->select('USUA_LOGIN','TITD_CORREO','TITU_NOMBRE','USUA_ID')->first();

                    $Template = str_replace(['#Entidad', '#Estado', '#Mensaje', '#Inconsistencias'],[$Correos->TITU_NOMBRE, $Estado, $Mensaje, $Comentario],$Template);

                    EnviarCorreo([$Correos->USUA_LOGIN, $Correos->TITD_CORREO], $templateAsunto, $Template, false);
                    Session::put('IdProyecto','');
                    histoActividadController::GuardarMensaje($Template, $templateAsunto, $Correos->USUA_ID);

            }else{
                    $Template = histoActividadController::GetTemplateEmail(41)->FORC_FORMATO;
                    $templateAsunto = histoActividadController::GetTemplateEmail(41)->FORC_ASUNTO;
                    $Correos = Titulares::where('titular.TITU_ID', $IdTitular)->where('TITDA_ID', 1)->join('titular_datos', 'titular_datos.TITU_ID','titular.TITU_ID')
                    ->join('usuario','USUA_ID', 'USUA_CREACION')->select('USUA_LOGIN','TITD_CORREO','TITU_NOMBRE','USUA_ID')->first();

                    $Template = str_replace(['#Entidad', '#Estado', '#Mensaje'],[$Correos->TITU_NOMBRE, $Estado, $Mensaje],$Template);

                    EnviarCorreo([$Correos->USUA_LOGIN, $Correos->TITD_CORREO], $templateAsunto, $Template, false);
                    Session::put('IdProyecto','');
                    histoActividadController::GuardarMensaje($Template, $templateAsunto, $Correos->USUA_ID);
            }
        }catch(Exception $ex){
            echo($ex);
         }
    }

    public function rechazar(Request $request)
    {
        try {
            $titular = Titulares::find($request->id);
            if($titular->TITE_ID == 1){
                $titular->timestamps = false;
                $titular->TITE_ID = 3;
                $titular->TITU_RECHAZO = $request->motivo;
                $titular->save();
                $Mensaje = 'La validación de la entidad creada no ha sido posible, pues se identifican las inconsistencias detalladas a continuación.  Ud. tendrá un máximo de 15 días habiles para subsanar estas inconsistencias sino el presente caso será objeto de depuración. Para subsanar las observaciones deberá llenar nuevamente el formulario de registro de titular.';
                $this->EnviarCorreo($titular->TITU_ID, 'Invalido', $Mensaje, $request->motivo);

                $estado = Titular_Estado::find(3);
                return view('main.titulares.estado-titular', compact('estado'));
            }
        } catch (QueryException $exception) { }

        return response()->json(['mensaje' => 'err'], 500);
    }

    public function aprobar(Request $request, $id)
    {
        try {
            $titular = Titulares::find($id);
            if($titular->TITE_ID == 1){
                $titular->timestamps = false;
                $titular->TITE_ID = 2;
                $titular->save();
                $Mensaje = 'La entidad ha sido validada y es posible completar el formulario en linea.  A partir de este momento, cualquier modificación a esta información, requerirá de completar el proceso de creación y validación nuevamente.';
                $this->EnviarCorreo($titular->TITU_ID, 'Aceptado', $Mensaje, '--');

                $estado = Titular_Estado::find(2);
                return view('main.titulares.estado-titular', compact('estado'));
            }
        } catch (QueryException $exception) { }

        return response()->json(['mensaje' => 'err'], 500);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        $datos = [
            'accion'   => 'guardar'
        ];
        return view('main.titulares.crear', compact('datos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarTitulares $request)
    {
        return $this->vista();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function refrescar(Request $request)
    {
        return $this->vista();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editar(Request $request, $id)
    {
        $datos = [
            'info' => Titulares::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.titulares.crear', compact('datos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarTitulares $request, $id)
    {
        Titulares::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function eliminar(Request $request, $id)
    {
        try {
            Titulares::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $user = Session::get("id_usuario");
        $data_req = Titulares::with(array('estado','usuario' => function($query){
        $query->select('USUA_ID','USUA_LOGIN');
        }))->orderBy('TITU_ID', 'desc')->paginate(50);
        return view('main.titulares.data', compact('user','data_req'));
    }

    public function vincular(Request $request){
        $Info = Titulares::where('TITU_ID', $request->Id)->leftjoin('usuario as u','u.USUA_ID','titular.USUA_CREACION')->first();
        $data_req = Usuario::where('USUA_ACTIVO',1)->paginate(50)->withPath(route('usuario.buscador', [2, '']));
        $proy_list = Proyecto::where('TITU_ID', $request->Id)->get();
        $list_count = count($proy_list);
        //Log::info($this->$request->Id);
        return view('main.titulares.vincular', compact('Info','data_req','request','proy_list','list_count'));
    }

    public function guardarVincular(Request $request){
        $dat = Titulares::find($request->ID_TITULAR);
        $dat->USUA_CREACION = $request->USUA_ID;
        $dat->save();
        $proy_list = Proyecto::where('TITU_ID', $request->ID_TITULAR)->get();
        $list_count = count($proy_list);
        if($list_count>0){
            for($i=0;$i<$list_count;$i++){
                $proyecto = Proyecto::where('PROY_ID', $proy_list[$i]->PROY_ID)->first();
                $proyecto->USUA_ID = $request->USUA_ID;
                $proyecto->save();
            }
        }
        Log::info($request->ID_TITULAR);
        //return view('main.titulares.data', compact('dat'));
    }
}
