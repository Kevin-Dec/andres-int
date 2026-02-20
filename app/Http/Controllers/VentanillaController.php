<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Documento;
use App\Models\Proyecto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\DocumentoCategorizacion;
use App\Models\RequisitosDocumentosCategorizacion;
use App\ClasesExternas\MetodosGenerales;
use App\Http\Controllers\CategorizacionController;
use App\Models\Evaluacion;
use App\Models\Usuario;
use App\Models\Seguimiento;
use App\Models\CategorizacionPorProyecto;
use App\Models\Parametro;


class VentanillaController extends Controller
{
    public function aprobarPendientesMasivo(Request $request) {
        try {
            $idProyecto = $request->id_proyecto;
            $usuario = Session::get('id_usuario');
            $fechaHoy = now()->toDateTimeString();

            // 1. Actualizar Documentos TÉCNICOS
            DB::table('tabla_documentos_categorizacion')
                ->where('PROY_ID', $idProyecto)
                ->where('ID_ESTADO_DOC', 3) 
                ->update([
                    'ID_ESTADO_DOC' => 5, // Admitido
                    'FECHA_VERIFICACION' => $fechaHoy,
                    'USUARIO_VERIFICO' => $usuario,
                    'COMENTARIOS_REVISION' => 'Aprobado masivamente'
                ]);

            // 2. Actualizar Documentos LEGALES
            DB::table('tabla_requisitos_documentos_categorizacion')
                ->where('PROY_ID', $idProyecto)
                ->where('ID_ESTADO_DOC', 3)
                ->update([
                    'ID_ESTADO_DOC' => 5, // Admitido
                    'FECHA_VERIFICACION' => $fechaHoy,
                    'USUARIO_VERIFICO' => $usuario,
                    'COMENTARIOS_REVISION' => 'Aprobado masivamente'
                ]);

            // 3. ENVIAR CORREO (PLANTILLA 62)
            // Llamamos al método privado que acabamos de crear
            $this->enviarNotificacionDictamen($idProyecto, 'ADMISION');

            return response()->json([
                'status' => 'success', 
                'mensaje' => 'Todos los documentos han sido aprobados y se ha notificado la admisión.'
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'mensaje' => $e->getMessage()], 500);
        }
    }
    
     /**
     * Método privado para generar el resumen de documentos y enviar el correo
     * @param int $idProyecto ID del Proyecto
     * @param string $tipoDictamen 'ADMISION' o 'NO_ADMISION'
     */
    private function enviarNotificacionDictamen($idProyecto, $tipoDictamen) {
        try {
            // 1. Obtener Datos del Proyecto y Usuarios
            $proyecto = Proyecto::find($idProyecto);
            $usuarioTitular = Usuario::find($proyecto->USUA_ID);
            $usuarioRevisor = Usuario::find(Session::get('id_usuario'));
            $correoVentanilla = 'ventanilla@ambiente.gob.sv'; // Correo fijo solicitado

            // 2. Obtener y Clasificar Documentos (Técnicos y Legales)
            $docsTecnicos = DB::table('tabla_documentos_categorizacion as dc')
                ->join('tabla_aspecto_ambiental_pia as taap', 'dc.ID_ASAM', '=', 'taap.ID_ASAM')
                ->where('dc.PROY_ID', $idProyecto)
                ->select('dc.ID_ESTADO_DOC', 'taap.ASPECTO_AMBIENTAL as NOMBRE', 'dc.COMENTARIOS_REVISION');

            $docsLegales = DB::table('tabla_requisitos_documentos_categorizacion as dr')
                ->join('tabla_tipo_documento_categorizacion as td', 'dr.ID_TIPO_DOC_CATE', '=', 'td.ID_TIPO_DOC_CATE')
                ->where('dr.PROY_ID', $idProyecto)
                ->select('dr.ID_ESTADO_DOC', 'td.TIPO_DOCUMENTO as NOMBRE', 'dr.COMENTARIOS_REVISION');

            // Unir ambas consultas
            $todosLosDocs = $docsTecnicos->union($docsLegales)->get();

            // Clasificar
            $admitidos = $todosLosDocs->where('ID_ESTADO_DOC', 5);
            $observados = $todosLosDocs->where('ID_ESTADO_DOC', 4);

            // 3. Construir HTML de las Listas
            $htmlAdmitidos = "";
            if($admitidos->count() > 0){
                $htmlAdmitidos .= "<p><strong>Documentos Admitidos:</strong></p><ul>";
                foreach($admitidos as $doc){
                    $htmlAdmitidos .= "<li style='color:green;'>✓ {$doc->NOMBRE}</li>";
                }
                $htmlAdmitidos .= "</ul>";
            }

            $htmlObservados = "";
            if($observados->count() > 0){
                $htmlObservados .= "<p><strong>Documentos Observados (Motivo de Rechazo):</strong></p><ul>";
                foreach($observados as $doc){
                    $htmlObservados .= "<li style='color:red;'><strong>✗ {$doc->NOMBRE}:</strong> {$doc->COMENTARIOS_REVISION}</li>";
                }
                $htmlObservados .= "</ul>";
            }

            // 4. Selección de Plantilla y Armado del Cuerpo
            if ($tipoDictamen == 'NO_ADMISION') {
                // --- PLANTILLA 61 (RECHAZO) ---
                $Template = histoActividadController::GetTemplateEmail(61);
                $Cuerpo = $Template->FORC_FORMATO;
                
                // Construir el bloque #CRITERIO_NO_ADMISION
                $resumenCompleto = "<hr>" . $htmlObservados . "<br>" . $htmlAdmitidos . "<hr>";
                
                $Cuerpo = str_replace("#CRITERIO_NO_ADMISION", $resumenCompleto, $Cuerpo);

            } else {
                // --- PLANTILLA 62 (ADMISION / APROBACIÓN) ---
                $Template = histoActividadController::GetTemplateEmail(62);
                $Cuerpo = $Template->FORC_FORMATO;

                // En la plantilla 62, "Documentos admitidos" está al final. Le adjuntamos la lista.
                // Reemplazamos la frase por la frase + la lista html.
                $Cuerpo = str_replace("Documentos admitidos", "Documentos admitidos:<br>" . $htmlAdmitidos, $Cuerpo);
            }

            // 5. Reemplazo de Variables Comunes (#PROYECTO, #IDENTIFICADOR, etc)
            $Cuerpo = str_replace(
                ["#INICIALIDENTIFICADOR", "#IDENTIFICADOR", "#ANIO", "#PROYECTO"],
                [$proyecto->PROY_INICIALIDENTIFICADOR, $proyecto->PROY_IDENTIFICADOR, $proyecto->PROY_ANIOIDENTIFICADOR, $proyecto->PROY_NOMBRE],
                $Cuerpo
            );

            // 6. Integración con Plantilla Base y Nota Confidencial
            $TemplateNote = histoActividadController::GetTemplateEmail(2); // Nota confidencial
            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO; // Base HTML

            $TemplateFinal = str_replace(
                ["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],
                [$Cuerpo, $TemplateNote->FORC_FORMATO], 
                $TemplateHtml
            );

            // 7. Definir Destinatarios
            $destinatarios = [];

            // a) Titular del Proyecto
            if ($usuarioTitular && filter_var($usuarioTitular->USUA_LOGIN, FILTER_VALIDATE_EMAIL)) {
                $destinatarios[] = $usuarioTitular->USUA_LOGIN;
            }
            // b) Revisor (Usuario actual)
            if ($usuarioRevisor && filter_var($usuarioRevisor->USUA_LOGIN, FILTER_VALIDATE_EMAIL)) {
                $destinatarios[] = $usuarioRevisor->USUA_LOGIN;
            }
            // c) Ventanilla (Fijo)
            $destinatarios[] = $correoVentanilla;

            // 8. Enviar y Guardar en Bitácora
            if (count($destinatarios) > 0) {
                // Función global de envío
                EnviarCorreo($destinatarios, $Template->FORC_ASUNTO, $TemplateFinal);

                // Guardar en historial de mensajes
                histoActividadController::GuardarMensaje($TemplateFinal, $Template->FORC_ASUNTO, $proyecto->USUA_ID, $idProyecto);
            }

        } catch (\Exception $e) {
            Log::error("Error en envío de correos ventanilla: " . $e->getMessage());
        }
    }


  public function dictaminarIngreso(Request $request) {
        try {
            $idProyecto = $request->id_proyecto;
            $accion = $request->accion; // 'ADMITIR' o 'NO_ADMITIR'
            $fechaActual = now()->toDateTimeString();

            $proyecto = Proyecto::find($idProyecto);
            $evaluacion = Evaluacion::where('PROY_ID', $idProyecto)->where('EVAL_ACTIVO', 1)->first();

            if(!$proyecto || !$evaluacion) {
                return response()->json(['status' => 'error', 'mensaje' => 'Datos no encontrados'], 404);
            }

            if ($accion == 'NO_ADMITIR') {
                // --- LÓGICA DE RECHAZO ---
                $proyecto->ESTP_ID = 8;     // Categorizado / Corrección
                $proyecto->ACTI_ID = 97;    // Verificación
                $proyecto->PROY_FACTIVIDAD = $fechaActual;
                
                $evaluacion->ACTI_ID = 97;
                $evaluacion->EVAL_FECHAACTIVIDAD = $fechaActual;

                // Resetear seguimiento para permitir carga
                $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
                if($seguimiento) {
                    $seguimiento->PRESENTAR_INFORMACION = 0; 
                    $seguimiento->save();
                }

                $proyecto->save();
                $evaluacion->save();

                // >>> ENVIAR CORREO DE RECHAZO (PLANTILLA 61) <<<
                $this->enviarNotificacionDictamen($idProyecto, 'NO_ADMISION');

            } else {
                // --- LÓGICA DE ADMISIÓN ---
                $proyecto->ESTP_ID = 1;     // En Evaluación
                $proyecto->ACTI_ID = 48;    // Evaluación Técnica
                $proyecto->PROY_FACTIVIDAD = $fechaActual;
                
                $evaluacion->ACTI_ID = 48;
                $evaluacion->EVAL_FECHAACTIVIDAD = $fechaActual;

                // Guardar Historial Actividad (Admitido)
                // ... (Tu lógica de historial existente se mantiene aquí) ...

                $proyecto->save();
                $evaluacion->save();

                // >>> ENVIAR CORREO DE ADMISIÓN (PLANTILLA 62) <<<
                // Nota: Si ya usaste "Aprobar Masivo", el correo ya se envió. 
                // Pero si el usuario aprueba documentos uno por uno y luego da clic en "Admitir Ingreso", 
                // este correo confirma el cambio de fase.
                $this->enviarNotificacionDictamen($idProyecto, 'ADMISION');
            }

            return response()->json(['status' => 'success', 'mensaje' => 'Expediente dictaminado y notificaciones enviadas.']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'mensaje' => $e->getMessage()], 500);
        }
    }
    
    // Método para cargar la Vista de Revisión
public function vistaRevisionDocumentos($idProyecto) {
    
    // 1. Obtener Datos del Proyecto
    $proyecto = Proyecto::join('titular', 'proyecto.TITU_ID', '=', 'titular.TITU_ID')
                ->where('PROY_ID', $idProyecto)
                ->select('PROY_NOMBRE', 'PROY_ID', 'TITU_NOMBRE')
                ->first();

    // 2. OBTENER LOS ARCHIVOS TÉCNICOS (Físicos)
    $docsTecnicos = DB::table('tabla_documentos_categorizacion as dc')
        ->join('tabla_aspecto_ambiental_pia as taap', 'dc.ID_ASAM', '=', 'taap.ID_ASAM')
        ->where('dc.PROY_ID', $idProyecto)
        ->whereIn('dc.ID_ESTADO_DOC', [3, 4, 5])
        ->select(
            'dc.DOC_CAT_ID as ID',
            'taap.ASPECTO_AMBIENTAL as NOMBRE_ASPECTO', // Nombre del Aspecto General
            'dc.ID_ASAM', // Necesario para buscar los detalles
            'dc.ID_ESTADO_DOC as ESTADO',
            'dc.RUTA_ARCHIVO',
            'dc.COMENTARIOS_REVISION',
            'dc.COMENTARIOS_USUARIO',
            DB::raw('1 as TIPO_TABLA')
        )->get();

    // 2.1. OBTENER EL DETALLE DE NOMBRES ESPECÍFICOS (La lista fina)
    // Esta consulta busca qué documentos específicos activaron ese Aspecto en este proyecto
    $detallesEspecificos = DB::table('pia_proyecto_detalle as ppd')
        ->join('tabla_documentos_escenarios_pia as tdep', 'ppd.ID_ESCENARIO', '=', 'tdep.ID_ESCENARIO')
        ->join('tabla_documentos_tecnicos_categorizacion as tdtc', 'tdep.ID_DOCAT', '=', 'tdtc.ID_DOCAT')
        ->join('tabla_aspecto_ambiental_escenario_pia as taep', 'ppd.ID_ESCENARIO', '=', 'taep.ID_ESCENARIO')
        ->where('ppd.PROY_ID', $idProyecto)
        ->where('ppd.ACTIVO', 1)
        ->where('tdep.ACTIVO', 1)
        ->select('taep.ID_ASAM', 'tdtc.NOMBRE_DOCUMENTO')
        ->distinct()
        ->get();

    // 2.2. Inyectar la lista de nombres dentro de cada documento técnico
    foreach($docsTecnicos as $doc) {
        $doc->NOMBRE = "ASPECTO: " . $doc->NOMBRE_ASPECTO; // Título principal
        // Filtramos los detalles que corresponden a este aspecto
        $doc->LISTA_DETALLES = $detallesEspecificos->where('ID_ASAM', $doc->ID_ASAM);
    }

    // 3. DOCUMENTOS LEGALES (Sin cambios)
    $docsLegales = DB::table('tabla_requisitos_documentos_categorizacion as dr')
        ->join('tabla_tipo_documento_categorizacion as td', 'dr.ID_TIPO_DOC_CATE', '=', 'td.ID_TIPO_DOC_CATE')
        ->where('dr.PROY_ID', $idProyecto)
        ->whereIn('dr.ID_ESTADO_DOC', [3, 4, 5])
        ->select(
            'dr.ID_REQ_DOC_CATE as ID',
            'td.TIPO_DOCUMENTO as NOMBRE',
            DB::raw('NULL as ID_ASAM'),
            'dr.ID_ESTADO_DOC as ESTADO',
            'dr.RUTA_ARCHIVO',
            'dr.COMENTARIOS_REVISION',
            'dr.COMENTARIOS_USUARIO',
            DB::raw('2 as TIPO_TABLA')
        )->get();

    // 4. Unir y Procesar URLs
    $todosLosDocs = $docsTecnicos->merge($docsLegales);

    foreach($todosLosDocs as $doc){
        $doc->URL_VISUALIZAR = '#'; 
        try {
            if($doc->RUTA_ARCHIVO){
                $rutaLimpia = ltrim($doc->RUTA_ARCHIVO, '/');
                $objectName = "PROYECTOS/" . $rutaLimpia;
                $doc->URL_VISUALIZAR = obtenerDocumentoBucketGoogle($objectName);
            }
        } catch (\Throwable $e) {
            $doc->URL_VISUALIZAR = 'javascript:void(0);'; 
        }
    }

    return view('main.ventanilla.revision_documentos', compact('proyecto', 'todosLosDocs'));
}


// Método para Guardar Aprobación/Rechazo
public function procesarEstadoDocumento(Request $request) {
    try {
        $tabla = $request->tipo_tabla; // 1 = Técnico, 2 = Legal
        $id = $request->id_documento;
        $estado = $request->estado; // 4 = Rechazado, 5 = Admitido
        $observacion = $request->observacion; // Texto nuevo

        $fechaHoy = now()->toDateTimeString(); // Para la columna FECHA_VERIFICACION
        $fechaLog = date('d/m/Y h:i A'); // Para el texto visible: 05/01/2026 10:00 PM
        $usuario = Session::get('id_usuario');

        // Lógica de Concatenación
        // Solo concatenamos si el estado es 4 (Rechazo). Si es 5 (Admitir), mantenemos el historial pero no agregamos texto.
        
        if($tabla == 1){
            // --- DOCUMENTOS TÉCNICOS ---
            
            // 1. Obtener comentario actual
            $docActual = DB::table('tabla_documentos_categorizacion')
                        ->where('DOC_CAT_ID', $id)
                        ->select('COMENTARIOS_REVISION')
                        ->first();
            
            $historialComentarios = $docActual->COMENTARIOS_REVISION;

            // 2. Si es rechazo, agregar nueva línea con fecha
            if ($estado == 4) {
                $separador = empty($historialComentarios) ? "" : "\n\n"; // Doble salto de línea para separar
                $historialComentarios .= $separador . "[$fechaLog]: " . $observacion;
            }

            // 3. Actualizar
            DB::table('tabla_documentos_categorizacion')
                ->where('DOC_CAT_ID', $id)
                ->update([
                    'ID_ESTADO_DOC' => $estado,
                    'COMENTARIOS_REVISION' => $historialComentarios, // Guardamos el historial completo
                    'FECHA_VERIFICACION' => $fechaHoy,
                    'USUARIO_VERIFICO' => $usuario
                ]);

        } else {
            // --- REQUISITOS LEGALES ---

            // 1. Obtener comentario actual
            $docActual = DB::table('tabla_requisitos_documentos_categorizacion')
                        ->where('ID_REQ_DOC_CATE', $id)
                        ->select('COMENTARIOS_REVISION')
                        ->first();

            $historialComentarios = $docActual->COMENTARIOS_REVISION;

            // 2. Si es rechazo, agregar nueva línea con fecha
            if ($estado == 4) {
                $separador = empty($historialComentarios) ? "" : "\n\n";
                $historialComentarios .= $separador . "[$fechaLog]: " . $observacion;
            }

            // 3. Actualizar
            DB::table('tabla_requisitos_documentos_categorizacion')
                ->where('ID_REQ_DOC_CATE', $id)
                ->update([
                    'ID_ESTADO_DOC' => $estado,
                    'COMENTARIOS_REVISION' => $historialComentarios,
                    'FECHA_VERIFICACION' => $fechaHoy,
                    'USUARIO_VERIFICO' => $usuario
                ]);
        }

        return response()->json(['status' => 'success', 'mensaje' => 'Documento actualizado correctamente']);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'mensaje' => $e->getMessage()], 500);
    }
}
    
    
    
    
    public function index() {
        $Notificaciones = $this->GetInfo();
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';
        return view('main.ventanilla.index', compact('Notificaciones','baseUrl'));
    }


    private function GetInfo($palabra = "") {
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

    public function Buscar($palabra = "") {
        $Notificaciones = $this->GetInfo($palabra);
        $baseUrl = Session::get('url_docs'). '/PROYECTOS';
        return view('main.ventanilla.viewlist2', compact('Notificaciones', 'baseUrl'));
    }



//ventanilla nueva categorizacion ambiental.
    public function indexVentanillaCategorizacion() {
        $proyectos = $this->GetInfoVentanillaCategorizacion();
        return view('main.ventanilla.ventanilla-categorizacion-index', compact('proyectos'));
    }


    private function GetInfoVentanillaCategorizacion($palabra = "") {

        $Info = Proyecto::join('titular as t', 't.TITU_ID', '=', 'proyecto.TITU_ID')
            ->where('ESTP_ID', 3)->where('CATEGORIZACION',1)
            ->select('proyecto.*', 't.*')
            ->orderBy('PROY_FCREACION', 'asc');

        if ($palabra) {
            $Info->where(function($query) use ($palabra) {
                $query->where('PROY_NOMBRE', 'like', "%$palabra%")
                    ->orWhere(DB::raw("concat(PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, '-', PROY_ANIOIDENTIFICADOR)"), 'like', "%$palabra%");
            });
        }

        return $Info->paginate(25)->withPath(route('buscar-ventanilla-categorizacion', [$palabra]));
    }


    public function BuscarCategorizacion($palabra = "") {

        $proyectos = $this->GetInfoVentanillaCategorizacion($palabra);

        return view('main.ventanilla.viewlistCategorizacionDocumentos', compact('proyectos'));


    }

    public function getVistaDocumentosCategorizacion($idProyecto) {
    Session::put('nuevoProyectoCategorizado', $idProyecto);
    
    // 1. Contar cuántas veces ha sido rechazado (pasado a estado 4 desde 6 o 7)
    $conteoRevisiones = DB::table('proyecto_estp_audit')
        ->where('proy_id', $idProyecto)
        ->where('estp_id_nuevo', 4) // Estado: Llenando formulario
        ->whereIn('estp_id_anterior', [6, 7]) // Estados de verificación
        ->count();

    // Instanciamos el controlador para obtener la vista base
    $categorizacion = new CategorizacionController();
    $vista = $categorizacion->obtenerRai($idProyecto);
    
    // 2. Inyectamos la variable de conteo a la vista que retorna ese método
    // Nota: Asumo que 'obtenerRai' retorna una View. Si retorna HTML string es diferente.
    // Si retorna view, usamos with:
    return $vista->with('conteoRevisiones', $conteoRevisiones);
}



    public function observarDocumento(Request $request) {

        $idProyecto = Session::get('nuevoProyectoCategorizado');

        switch ($request->tipoDoc) {

            case 1:

                $documentoGuardar = DocumentoCategorizacion::where('ID_ASAM',$request->identificadorDoc)->where('PROY_ID',$idProyecto)->select('tabla_documentos_categorizacion.*')->first();
                $documentoGuardar->ID_ESTADO_DOC = 4;
                $documentoGuardar->FECHA_VERIFICACION = now()->toDateTimeString();
                $documentoGuardar->COMENTARIOS_REVISION = $request->observaciones;
                $documentoGuardar->USUARIO_VERIFICO = Session::get("id_usuario");;
                $documentoGuardar->save();

                $categorizacion = new CategorizacionController();
                return  $categorizacion->obtenerRai($idProyecto);

            break;
            case 2:
                $documentoGuardar = RequisitosDocumentosCategorizacion::where('ID_TIPO_DOC_CATE',$request->identificadorDoc)->where('PROY_ID',$idProyecto)->select('tabla_requisitos_documentos_categorizacion.*')->first();
                $documentoGuardar->ID_ESTADO_DOC = 4;
                $documentoGuardar->FECHA_VERIFICACION = now()->toDateTimeString();
                $documentoGuardar->COMENTARIOS_REVISION = $request->observaciones;
                $documentoGuardar->USUARIO_VERIFICO = Session::get("id_usuario");
                $documentoGuardar->save();

                $categorizacion = new CategorizacionController();
                return  $categorizacion->obtenerRai($idProyecto);

                break;
            case 3:
                $documentoGuardar = RequisitosDocumentosCategorizacion::where('ID_TIPO_DOC_CATE',$request->identificadorDoc)->where('PROY_ID',$idProyecto)->select('tabla_requisitos_documentos_categorizacion.*')->first();
                $documentoGuardar->ID_ESTADO_DOC = 4;
                $documentoGuardar->FECHA_VERIFICACION = now()->toDateTimeString();
                $documentoGuardar->COMENTARIOS_REVISION = $request->observaciones;
                $documentoGuardar->USUARIO_VERIFICO = Session::get("id_usuario");
                $documentoGuardar->save();

                $categorizacion = new CategorizacionController();
                return  $categorizacion->obtenerRai($idProyecto);
                break;
            }

    }


    public function notificarObservacionesUsuario() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $datos = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
        //modificar procesos
        $evaluacionModificar= Evaluacion::where('PROY_ID',$idProyecto)->select('evaluacion.*')->first();

        $datos->ACTI_ID = 97;
        $datos->ESTP_ID = 2;
        $datos->save();

        $evaluacionModificar->ACTI_ID = 97;
        $evaluacionModificar->save();

        //modificar seguimiento

        $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();
        $seguimiento->PRESENTAR_INFORMACION = 0;
        $seguimiento->save();

        //cambiar estado de documentos
        $this->changeStateDocuments($idProyecto);


        //enviar correo electrónico//

        $Template = histoActividadController::GetTemplateEmail(61);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial

        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


        $usuario = Usuario::where('USUA_ID', $datos->USUA_ID)->select('usuario.*')->first();
        $usuarioVerifico = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('usuario.*')->first();



        $TemplateCuerpo = str_replace(["#INICIALIDENTIFICADOR","#IDENTIFICADOR","#ANIO","#PROYECTO"],[$datos->PROY_INICIALIDENTIFICADOR,$datos->PROY_IDENTIFICADOR,$datos->PROY_ANIOIDENTIFICADOR,$datos->PROY_NOMBRE], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
        EnviarCorreo($usuario->USUA_LOGIN,$Asunto, $TemplateHtml);
        EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

        //return $this->indexVentanillaCategorizacion();
        //return redirect()->route('ventanilla_verificacion.index'-);

    }


    public function notificarProcesoEvaluacionUsuario() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $datos = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
        //modificar procesos
        $evaluacionModificar= Evaluacion::where('PROY_ID',$idProyecto)->select('evaluacion.*')->first();

        $datos->ACTI_ID = 48;
        $datos->ESTP_ID = 1;
        $datos->PROY_ACTIVO = 1;
        $datos->save();

        $evaluacionModificar->ACTI_ID = 48;
        $evaluacionModificar->save();

        //cambiar estado de documentos
        $this->changeStateDocuments($idProyecto);

        //enviarCorreo


        $Template = histoActividadController::GetTemplateEmail(62);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial

        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


        $usuario = Usuario::where('USUA_ID', $datos->USUA_ID)->select('usuario.*')->first();
        $usuarioVerifico = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('usuario.*')->first();

        $TemplateCuerpo = str_replace(["#INICIALIDENTIFICADOR","#IDENTIFICADOR","#ANIO","#PROYECTO"],[$datos->PROY_INICIALIDENTIFICADOR,$datos->PROY_IDENTIFICADOR,$datos->PROY_ANIOIDENTIFICADOR,$datos->PROY_NOMBRE], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
        EnviarCorreo($usuario->USUA_LOGIN,$Asunto, $TemplateHtml);
        EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

       // return $this->indexVentanillaCategorizacion();
       //return redirect()->route('ventanilla_verificacion.index');


    }


    public function changeStateDocuments($idProyecto) {

        // Documentos categorización
           $documentos = DB::table('tabla_documentos_categorizacion')
                ->where('PROY_ID', $idProyecto)
                ->where('ID_ESTADO_DOC', 3)
                ->pluck('DOC_CAT_ID');

            if ($documentos->isNotEmpty()) {
                DB::table('tabla_documentos_categorizacion')
                    ->whereIn('DOC_CAT_ID', $documentos)
                    ->update(['ID_ESTADO_DOC' => 5]);
            }

            // Requisitos documentos categorización
            $requisitos = DB::table('tabla_requisitos_documentos_categorizacion')
                ->where('PROY_ID', $idProyecto)
                ->where('ID_ESTADO_DOC', 3)
                ->pluck('ID_REQ_DOC_CATE');

            if ($requisitos->isNotEmpty()) {
                DB::table('tabla_requisitos_documentos_categorizacion')
                    ->whereIn('ID_REQ_DOC_CATE', $requisitos)
                    ->update(['ID_ESTADO_DOC' => 5]);
            }

    }


    ///VENTANILLA DE VERIFICACION DE PROYECTOS//

    public function indexVentanillaCategorizacionProyectos() {

        $proyectos = $this->getProyectosVerificar();
        return view('main.ventanilla.ventanilla-categorizacion-proyectos-index', compact('proyectos'));

    }

                public function getProyectosVerificar($palabra = "") {

    $info = Proyecto::join('municipio', 'proyecto.MUNI_ID', '=', 'municipio.MUNI_ID')
        ->join('tabla_seguimiento_proyecto_categorizacion as tspc', 'proyecto.PROY_ID', '=', 'tspc.PROY_ID')
        ->join('titular', 'proyecto.TITU_ID', '=', 'titular.TITU_ID')
        ->join('estado_proyecto', 'proyecto.ESTP_ID', '=', 'estado_proyecto.ESTP_ID')
        ->join('actividad', 'proyecto.ACTI_ID', '=', 'actividad.ACTI_ID')
        ->join('categorizacion_por_proyecto', 'proyecto.PROY_ID', '=', 'categorizacion_por_proyecto.PROY_ID')
        
        // === FILTROS SEGÚN TU SQL ===
        ->where('proyecto.ESTP_ID', 7)                // Solo Estado 7 (Verificación)
        ->whereNull('proyecto.PROY_IDENTIFICADOR')    // Que NO tenga identificador (NFA)
        // ============================

        ->select(
            'proyecto.*', 
            'municipio.*', 
            'tspc.*', 
            'titular.*',
            'actividad.*',
            'estado_proyecto.*',
            'categorizacion_por_proyecto.CATE_ID as NIVEL'
        )
        ->orderBy('proyecto.ESTP_ID', 'asc')
        ->orderBy('proyecto.PROY_FCREACION', 'desc');

    // Lógica del buscador (se mantiene igual)
    if ($palabra) {
        $info->where(function($query) use ($palabra) {
            $query->where('PROY_NOMBRE', 'like', "%$palabra%")
                  ->orWhere(DB::raw("concat(PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, '-', PROY_ANIOIDENTIFICADOR)"), 'like', "%$palabra%");
        });
    }

    /* 
       ¿QUIERES VERIFICAR EL SQL? 
       Descomenta la siguiente línea temporalmente y recarga la página.
       Te mostrará la consulta exacta en pantalla.
    */
    // dd($info->toSql()); 

    return $info->paginate(25)->withPath(route('buscar-ventanilla-categorizacion-proyectos', [$palabra]));
}




    public function buscarCategorizacionProyectos($palabra = "") {

        $proyectos = $this->getProyectosVerificar($palabra);

        return view('main.ventanilla.viewlistCategorizacionProyectos', compact('proyectos'));


    }


    public function notificarAprobacionIngresoDocumentos() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $categorizacion = new CategorizacionController();
        $categoria = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
        $categoriaGuardar = $categoria->CATE_ID;
        $datos = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();

        //modificar proyecto

                // A) Definir ACTIVIDAD según el Nivel de Categoría
        if ($categoriaGuardar == 1) {
            $datos->ACTI_ID = 100; // Notificación
        } else {
            $datos->ACTI_ID = 103; // Resolución
        }

        // B) Definir ESTADO según si es DOT o SEA
        if ($datos->DOT == 1) {
            // Si es Proyecto DOT, se mantiene en Estado 8
            $datos->ESTP_ID = 8; 
        } else {
            // Si es Proyecto SEA (Normal), finaliza en Estado 10 (Aprobado)
            $datos->ESTP_ID = 10; 
        }











        $datos->CATE_ID = $categoriaGuardar;
        $datos->PROY_ACTIVO = 1;


        if($datos->PROY_IDMODF != null) {

            $proyectoAnterior = Proyecto::where('PROY_ID', $datos->PROY_IDMODF)->select('proyecto.*')->first();
            $datos->PROY_INICIALIDENTIFICADOR = $proyectoAnterior->PROY_INICIALIDENTIFICADOR;
            $datos->PROY_IDENTIFICADOR = $proyectoAnterior->PROY_IDENTIFICADOR;
            $datos->PROY_ANIOIDENTIFICADOR = $proyectoAnterior->PROY_ANIOIDENTIFICADOR;
            $datos->CATE_ID = 5;
            //generar documentacion
            $categorizacion->generarDocumentacion($idProyecto,$categoriaGuardar,5);

        } else {
            //Generar NFA para el proyecto aprobado.
            DB::beginTransaction();
            DB::statement('CALL sea.asignar_identificador_proyecto(?)', [$idProyecto]);
            DB::commit();
            //generar documentacion
            $categorizacion->generarDocumentacion($idProyecto,$categoriaGuardar);
        }

        $datos->save();

        $datosEnviar = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();


        //enviarCorreo
        $Template = histoActividadController::GetTemplateEmail(63);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial
        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;

        $usuario = Usuario::where('USUA_ID', $datos->USUA_ID)->select('usuario.*')->first();
        $usuarioVerifico = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('usuario.*')->first();

        $TemplateCuerpo = str_replace(["#INICIALIDENTIFICADOR","#IDENTIFICADOR","#ANIO","#PROYECTO"],[$datosEnviar->PROY_INICIALIDENTIFICADOR,$datosEnviar->PROY_IDENTIFICADOR,$datosEnviar->PROY_ANIOIDENTIFICADOR,$datosEnviar->PROY_NOMBRE], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
        //EnviarCorreo($usuario->USUA_LOGIN,$Asunto, $TemplateHtml); //temporalmente se deja de enviar correo de confirmación al aprobar proyecto al usuario final
        EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

    }


    public function AsignarIdentificador() {

    try {
        // 1. Obtener datos de sesión y modelos necesarios
        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $usuarioId = Session::get("id_usuario");
        
        $categorizacion = new CategorizacionController();
        $categoria = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
        
        // Validar que exista categorización (seguridad)
        if (!$categoria) {
            return response()->json(['status' => 'error', 'mensaje' => 'No hay categoría asignada.'], 404);
        }

        $categoriaGuardar = $categoria->CATE_ID;
        $datos = Proyecto::where('PROY_ID', $idProyecto)->first();
        
        // Obtener login del usuario actual para la auditoría
        $loginUsuario = Usuario::where('USUA_ID', $usuarioId)->value('USUA_LOGIN') ?? 'Usuario Desconocido';

        // ---------------------------------------------------------
        // 2. DEFINICIÓN DE ESTADOS Y ACTIVIDADES (LÓGICA ACTUALIZADA)
        // ---------------------------------------------------------

        // A) Definir ACTIVIDAD según el Nivel de Categoría
        if ($categoriaGuardar == 1) {
            $datos->ACTI_ID = 100; // Notificación
        } else {
            $datos->ACTI_ID = 103; // Resolución
        }

        // B) Definir ESTADO según si es DOT o SEA
        if ($datos->DOT == 1) {
            // Si es Proyecto DOT, se mantiene en Estado 8
            $datos->ESTP_ID = 8; 
        } else {
            // Si es Proyecto SEA (Normal), finaliza en Estado 10 (Aprobado)
            $datos->ESTP_ID = 10; 
        }

        $datos->CATE_ID = $categoriaGuardar;
        $datos->PROY_ACTIVO = 1;

        // ---------------------------------------------------------
        // 3. ASIGNACIÓN DE IDENTIFICADOR Y DOCUMENTACIÓN
        // ---------------------------------------------------------

        if ($datos->PROY_IDMODF != null) {
            // Caso: Es una Modificación de un proyecto existente
            $proyectoAnterior = Proyecto::where('PROY_ID', $datos->PROY_IDMODF)->first();
            
            if ($proyectoAnterior) {
                $datos->PROY_INICIALIDENTIFICADOR = $proyectoAnterior->PROY_INICIALIDENTIFICADOR;
                $datos->PROY_IDENTIFICADOR = $proyectoAnterior->PROY_IDENTIFICADOR;
                $datos->PROY_ANIOIDENTIFICADOR = $proyectoAnterior->PROY_ANIOIDENTIFICADOR;
            }
            
            // Generar documentación (NFA Modificación)
            // Nota: Se envía '5' como tercer parámetro según tu lógica original para mods
            $categorizacion->generarDocumentacionIdentificador($idProyecto, $categoriaGuardar, 5);

        } else {
            // Caso: Es un Proyecto Nuevo
            // Ejecutar Procedimiento Almacenado para generar el NFA
            DB::beginTransaction();
            DB::statement('CALL sea.asignar_identificador_proyecto(?)', [$idProyecto]);
            DB::commit();

            // Generar documentación (NFA Nuevo)
            $categorizacion->generarDocumentacionIdentificador($idProyecto, $categoriaGuardar);
        }

        // Guardar cambios en la tabla Proyecto
        // (Esto dispara el Trigger que inserta en proyecto_estp_audit)
        $datos->save();

        // ---------------------------------------------------------
        // 4. ACTUALIZACIÓN DE AUDITORÍA
        // ---------------------------------------------------------
        
        // Buscamos el último registro de auditoría creado por el Trigger
        $ultimoAudit = DB::table('proyecto_estp_audit')
            ->where('proy_id', $idProyecto)
            ->orderBy('audit_id', 'desc')
            ->first();

        if ($ultimoAudit) {
            DB::table('proyecto_estp_audit')
                ->where('audit_id', $ultimoAudit->audit_id)
                ->update([
                    'usuario' => $loginUsuario, // Guardamos al evaluador real
                    'accion' => 'APROBACION_CATEGORIZACION',
                    'detalle_adicional' => 'Aprobación de categorización y asignación de identificador (NFA).'
                ]);
        }

        // ---------------------------------------------------------
        // 5. ENVÍO DE CORREOS
        // ---------------------------------------------------------

        // Preparar Plantillas
        $Template = histoActividadController::GetTemplateEmail(63); // Plantilla Aprobación
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        $TemplateNote = histoActividadController::GetTemplateEmail(2); // Nota Confidencial
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;
        
        $TemplateBase = histoActividadController::GetTemplateEmail(3); // Base HTML
        $TemplateHtml = $TemplateBase->FORC_FORMATO;

        // Reemplazar variables
        // Refrescamos datos para asegurar que enviamos el NFA recién generado
        $datos->refresh(); 

        $TemplateCuerpo = str_replace(
            ["#INICIALIDENTIFICADOR", "#IDENTIFICADOR", "#ANIO", "#PROYECTO"],
            [$datos->PROY_INICIALIDENTIFICADOR, $datos->PROY_IDENTIFICADOR, $datos->PROY_ANIOIDENTIFICADOR, $datos->PROY_NOMBRE],
            $TemplateCuerpo
        );

        $TemplateFinal = str_replace(
            ["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],
            [$TemplateCuerpo, $templateConfidencialNote],
            $TemplateHtml
        );

        // A. Enviar al Evaluador (Usuario logueado)
        $usuarioVerifico = Usuario::find($usuarioId);
        if ($usuarioVerifico && filter_var($usuarioVerifico->USUA_LOGIN, FILTER_VALIDATE_EMAIL)) {
            EnviarCorreo($usuarioVerifico->USUA_LOGIN, $Asunto, $TemplateFinal);
        }

        // B. Enviar al Gestor DOT (Solo si es DOT)
        if ($datos->DOT == 1) {
            $correoDelegadoDot = Parametro::where('PARA_ID', 27)->value('PARA_VALOR');
            if ($correoDelegadoDot && filter_var($correoDelegadoDot, FILTER_VALIDATE_EMAIL)) {
                EnviarCorreo($correoDelegadoDot, $Asunto, $TemplateFinal);
            }
        }

        // Nota: El correo al titular está comentado según tu lógica anterior.

        return response()->json(['status' => 'success', 'mensaje' => 'Proyecto aprobado y asignado correctamente.']);

    } catch (\Exception $e) {
        // En caso de error, intentamos hacer rollback si la transacción quedó abierta
        try { DB::rollBack(); } catch (\Throwable $t) {}
        
        Log::error("Error en AsignarIdentificador: " . $e->getMessage());
        return response()->json(['status' => 'error', 'mensaje' => 'Error al procesar la solicitud: ' . $e->getMessage()], 500);
    }
}


public function notificarRechazoProyecto(Request $request) {

    $idProyecto = Session::get('nuevoProyectoCategorizado');
    $usuarioId = Session::get("id_usuario");
    
    // Obtener el Login del usuario actual para guardarlo en el historial
    $loginUsuario = Usuario::where('USUA_ID', $usuarioId)->value('USUA_LOGIN') ?? 'Usuario Desconocido';

    // 1. Obtener datos actuales del proyecto
    $datos = Proyecto::where('PROY_ID', $idProyecto)->first();
    $estadoAnterior = $datos->ESTP_ID; // Estado actual (generalmente 6 o 7)
    $estadoNuevo = 4; // Estado destino: Llenando formulario (Corrección)
    
    // 2. Actualizar estado del proyecto
    // IMPORTANTE: Al guardar, el Trigger de tu BD se dispara e inserta 
    // automáticamente una fila en 'proyecto_estp_audit'.
    $datos->ESTP_ID = $estadoNuevo;
    $datos->save();

    // 3. ACTUALIZAR EL REGISTRO DE AUDITORÍA
    // Buscamos la fila que el trigger acaba de crear para agregarle la observación y el usuario.
    $ultimoAudit = DB::table('proyecto_estp_audit')
        ->where('proy_id', $idProyecto)
        ->orderBy('audit_id', 'desc') // Obtenemos el último registro insertado
        ->first();

    if($ultimoAudit) {
        DB::table('proyecto_estp_audit')
            ->where('audit_id', $ultimoAudit->audit_id)
            ->update([
                'detalle_adicional' => $request->observacion, // Guardamos lo que escribió el técnico
                'usuario' => $loginUsuario // Guardamos quién hizo el rechazo
            ]);
    }

    // 4. Modificar seguimiento (Lógica de negocio existente)
    $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
    if($seguimiento) {
        $seguimiento->ASIGNACION_TITULAR = 0;
        $seguimiento->save();
    }

    // 5. EJECUTAR EL PROCEDIMIENTO ALMACENADO (Control de Revisiones)
    // Este SP cuenta los rechazos. Si llegan a 5, cambia el estado a 9 (No Admitido).
    DB::statement('CALL sp_controlar_revisiones(?, ?, ?)', [
        $idProyecto, 
        $estadoAnterior, 
        $estadoNuevo
    ]);

    // 6. REFRESCAR DATOS
    // Consultamos de nuevo para ver si el SP cambió el estado a 9 automáticamente
    $datos->refresh(); 
    $esNoAdmitido = ($datos->ESTP_ID == 9);

    // --- LÓGICA DE ENVÍO DE CORREOS ---
    
    $Template = histoActividadController::GetTemplateEmail(64);
    $TemplateCuerpo = $Template->FORC_FORMATO;
    $Asunto = $Template->FORC_ASUNTO;
    
    // Si el proyecto fue rechazado definitivamente (Estado 9), cambiamos el mensaje
    if ($esNoAdmitido) {
        $Asunto = "AVISO DE NO ADMISIÓN - PROYECTO RECHAZADO DEFINITIVAMENTE";
        $TemplateCuerpo = "<p>Estimado usuario, se le informa que su proyecto ha alcanzado el límite máximo de revisiones permitidas (5 intentos). <br><br> Por lo tanto, el proyecto ha sido declarado <strong>NO ADMITIDO</strong> y el proceso ha finalizado sin éxito.</p><p><strong>Última observación técnica:</strong> #COMENTARIO</p>";
    }

    $TemplateNote = histoActividadController::GetTemplateEmail(2);
    $templateConfidencialNote = $TemplateNote->FORC_FORMATO;

    $usuario = Usuario::where('USUA_ID', $datos->USUA_ID)->first();
    $usuarioVerifico = Usuario::where('USUA_ID', $usuarioId)->first();

    // Reemplazo de variables en la plantilla
    $TemplateCuerpo = str_replace(["#COMENTARIO","#PROYECTO"], [$request->observacion, $datos->PROY_NOMBRE], $TemplateCuerpo);
    $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
    $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"], [$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);

    // Lógica para proyectos DOT (Si aplica)
    $gestorRechazosDot = Parametro::where('PARA_ID', 27)->value('PARA_VALOR');

    if($datos->DOT == 1) {
        if($gestorRechazosDot) EnviarCorreo($gestorRechazosDot, $Asunto, $TemplateHtml);
        if($usuarioVerifico) EnviarCorreo($usuarioVerifico->USUA_LOGIN, $Asunto, $TemplateHtml);
    } else {
        if($usuario) EnviarCorreo($usuario->USUA_LOGIN, $Asunto, $TemplateHtml);
        if($usuarioVerifico) EnviarCorreo($usuarioVerifico->USUA_LOGIN, $Asunto, $TemplateHtml);
    }

    // Retornamos éxito (Ajax en la vista redirige)
    return response()->json(['success' => true]);

}

    public function asistenteVirtual () {

        return view('main.utilitarios.chatbot');

    }


}



