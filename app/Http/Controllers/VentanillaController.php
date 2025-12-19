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
        $categorizacion = new CategorizacionController();
        return  $categorizacion->obtenerRai($idProyecto);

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
        //return redirect()->route('ventanilla_verificacion.index');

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

        $info = Proyecto::where('proyecto.ESTP_ID',7)->where('CATEGORIZACION', 1)
            ->join('municipio', 'proyecto.MUNI_ID', 'municipio.MUNI_ID')
            ->join('tabla_seguimiento_proyecto_categorizacion as tspc' , 'proyecto.PROY_ID', 'tspc.PROY_ID')
            ->join('titular', 'proyecto.TITU_ID', 'titular.TITU_ID')
            ->join('estado_proyecto', 'proyecto.ESTP_ID', 'estado_proyecto.ESTP_ID')
            ->join('actividad', 'proyecto.ACTI_ID', 'actividad.ACTI_ID')
            ->join('categorizacion_por_proyecto', 'proyecto.PROY_ID', 'categorizacion_por_proyecto.PROY_ID')
            ->select('proyecto.*', 'municipio.*', 'tspc.*', 'titular.*','actividad.*','estado_proyecto.*','categorizacion_por_proyecto.CATE_ID as NIVEL');


            if ($palabra) {
                $info->where(function($query) use ($palabra) {
                    $query->where('PROY_NOMBRE', 'like', "%$palabra%");
                });
            }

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

        if($categoriaGuardar == 1) {

            $datos->ESTP_ID = 6;
            $datos->ACTI_ID = 100;

        } else {

            $datos->ESTP_ID = 2;
            $datos->ACTI_ID = 97;

        }

        $datos->CATE_ID = $categoriaGuardar;
        //$datos->PROY_ACTIVO = 1;


        if($datos->PROY_IDMODF != null) {

            $proyectoAnterior = Proyecto::where('PROY_ID', $datos->PROY_IDMODF)->select('proyecto.*')->first();
            $datos->PROY_INICIALIDENTIFICADOR = $proyectoAnterior->PROY_INICIALIDENTIFICADOR;
            $datos->PROY_IDENTIFICADOR = $proyectoAnterior->PROY_IDENTIFICADOR;
            $datos->PROY_ANIOIDENTIFICADOR = $proyectoAnterior->PROY_ANIOIDENTIFICADOR;
            $datos->CATE_ID = 5;
            //generar documentacion
            $categorizacion->generarDocumentacion($idProyecto,$categoriaGuardar,5);

        } else {
            //Generar NFA para el proyecto aprobado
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
        //EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

    }


    public function AsignarIdentificador() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $categorizacion = new CategorizacionController();
        $categoria = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
        $categoriaGuardar = $categoria->CATE_ID;
        $datos = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();

        //modificar proyecto

        if($categoriaGuardar == 1) {

            $datos->ESTP_ID = 6;
            $datos->ACTI_ID = 100;

        } else {

            $datos->ESTP_ID = 7;
            $datos->ACTI_ID = 103;

        }

        $datos->CATE_ID = $categoriaGuardar;
        //$datos->PROY_ACTIVO = 1;


        if($datos->PROY_IDMODF != null) {

            $proyectoAnterior = Proyecto::where('PROY_ID', $datos->PROY_IDMODF)->select('proyecto.*')->first();
            $datos->PROY_INICIALIDENTIFICADOR = $proyectoAnterior->PROY_INICIALIDENTIFICADOR;
            $datos->PROY_IDENTIFICADOR = $proyectoAnterior->PROY_IDENTIFICADOR;
            $datos->PROY_ANIOIDENTIFICADOR = $proyectoAnterior->PROY_ANIOIDENTIFICADOR;
            $datos->CATE_ID = 5;
            //generar documentacion
            $categorizacion->generarDocumentacionIdentificador($idProyecto,$categoriaGuardar,5);

        } else {
            //Generar NFA para el proyecto aprobado
            DB::beginTransaction();
            DB::statement('CALL sea.asignar_identificador_proyecto(?)', [$idProyecto]);
            DB::commit();
            //generar documentacion
            $categorizacion->generarDocumentacionIdentificador($idProyecto,$categoriaGuardar);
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
        //EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

    }


    public function notificarRechazoProyecto(Request $request) {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $datos = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
        $datos->ESTP_ID = 4;
        $datos->save();

        //modificar seguimiento
        $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();
        $seguimiento->ASIGNACION_TITULAR = 0;
        $seguimiento->save();

        //enviar correo electrónico//

        $Template = histoActividadController::GetTemplateEmail(64);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial

        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


        $usuario = Usuario::where('USUA_ID', $datos->USUA_ID)->select('usuario.*')->first();
        $usuarioVerifico = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('usuario.*')->first();


        $TemplateCuerpo = str_replace(["#COMENTARIO","#PROYECTO"],[$request->observacion,$datos->PROY_NOMBRE], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);

        //NUEVA LÓGICA PARA RECHAZOS DOT//
        $gestorRechazosDot = Parametro::where('PARA_ID', 27)->select('PARA_VALOR')->first();

        if($datos->DOT == 1) {

            EnviarCorreo($gestorRechazosDot->PARA_VALOR,$Asunto, $TemplateHtml); //envío de correo al gestor de rechazos DOT
            EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

        } else {

            EnviarCorreo($usuario->USUA_LOGIN,$Asunto, $TemplateHtml); //Envío de correo al usuario final
            EnviarCorreo($usuarioVerifico->USUA_LOGIN,$Asunto, $TemplateHtml);

        }

        //NUEVA LÓGICA PARA RECHAZOS DOT//

    }


    public function asistenteVirtual () {

        return view('main.utilitarios.chatbot');

    }


}



