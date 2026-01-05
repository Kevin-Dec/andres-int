<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Carbon\Carbon;
use Exception;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Google\Cloud\Storage\StorageClient;
use Illuminate\Support\Str;


use App\Models\TipoAprobacionGoogle;
use App\Models\Usuario;
use App\Models\AprobacionGoogle;
use App\Models\ParametrosServidoresFirmaElectronica;
use App\Models\ConsultaPublica;
use App\Models\Departamentos;
use App\Models\EstadoAprobacion;
use App\Models\Municipios;
use App\Models\RecursoGoogle;
use App\Models\Proyecto;
use App\Models\Parametro;
use App\Models\RecursoGooglePorUsuario;
use App\Models\PlantillaDocumentoGoogle;
use App\Models\Titular_Datos;
use App\Models\Titulares;
use App\Models\Evaluacion;
use App\Models\SolicitudFirmaGoogle;
use App\Models\SolicitudFirmaGoogleEstructura;
use App\Models\TecnicoProyecto;
use App\Models\Tecnicos;
use App\Models\TipoDocumentoGoogle;
use App\Models\Usuarios;
use App\Models\ParametrosFirmaCertificada;
use App\Models\AsignacionFirmaGoogle;
use App\Models\NumeroCorrelativo;
use App\Models\TipoDocumento;
use Hamcrest\Core\IsNull;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\Switch_;
use Swift;

//FES
use setasign\Fpdi\Tcpdf\Fpdi;
use setasign\Fpdi\PdfParser\StreamReader;



class GoogleController extends Controller {


   public function index() {

        $directoriosDrive = $this->cargarDirectoriosDriveSea();

    return view('main.aprobaciones_google_drive.misCarpetas', compact('directoriosDrive'));

   }



   //SOLICITUD APROBACIONES-//

   public function modalSocilitudAprobacion($basename) {

    $tipoAprobacion = TipoAprobacionGoogle::all();
    $usuarios = Usuario::where('USUA_ACTIVO', 1)->where('TIPO_ID', 'I')->select('usuario.*')->get();

    return view('main.aprobaciones_google_drive.solicitarAprobacion_modal', compact('tipoAprobacion', 'usuarios', 'basename'));

   }



   public function agregarSolicitudAprobacion(Request $request) {

        $userSolicitud = Session::get("id_usuario");
        $fechaSolicitud = Carbon::now();
        $recurso = RecursoGoogle::where('BASENAME', $request->basename)->first();
        $IdRecurso = $recurso->ID_RECURSO;

        $solicitarAprobacion = new AprobacionGoogle();

        $solicitarAprobacion->ID_TIPO_APROBACION = $request->tipoAprobacion;
        $solicitarAprobacion->ID_RECURSO = $IdRecurso;
        $solicitarAprobacion->ID_USUARIO_ASIGNADO = $request->solicitudUsuario;
        $solicitarAprobacion->ID_USUARIO_SOLICITO = $userSolicitud;
        $solicitarAprobacion->ID_ESTADO_APROBACION = 1;
        $solicitarAprobacion->FECHA_SOLICITUD = $fechaSolicitud;
        $solicitarAprobacion->COMENTARIOS_SOLICITUD = $request->comentariosSolicitud;
        $solicitarAprobacion->ACTIVO = 1;

        $solicitarAprobacion->save();

         //obteniendo nombre de usuario solicitó aprobación

         $nameUserSolicito = Usuario::where('USUA_ID', $userSolicitud)->select('usuario.*')->first();
         $nameUserAsignado = Usuario::where('USUA_ID', $request->solicitudUsuario)->select('usuario.*')->first();

        try{
            //obtener template cuerpo del correo
            $Template = histoActividadController::GetTemplateEmail(54);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            //obtener nota confidencial

            $TemplateNote = histoActividadController::GetTemplateEmail(2);
            $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


            $TemplateCuerpo = str_replace(["#NAME","#USUARIO","#USUARIO_ASIGNADO","#OBS"],[$recurso->NAME,$nameUserSolicito->USUA_NOMBRE,$nameUserAsignado->USUA_NOMBRE,$request->comentariosSolicitud], $TemplateCuerpo);
            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
            EnviarCorreo($nameUserAsignado->USUA_LOGIN,$Asunto, $TemplateHtml);

        }catch(Exception $ex){ }

   }


   //APROBACIONES//
   public function getModalAprobacion($ID_APROBACION) {

        $estadoAprobacion = EstadoAprobacion::whereIn('ID_ESTADO_APROBACION',[2,3,4])->get();

        return view('main.aprobaciones_google_drive.aprobaciones-modal', compact('estadoAprobacion', 'ID_APROBACION'));

   }



   public function agregarAprobacion(Request $request) {

        $modificarAprobacion = AprobacionGoogle::where('ID_APROBACION', $request->ID_APROBACION)->first();
        $fechaRevision = Carbon::now();

        $modificarAprobacion->ID_ESTADO_APROBACION = $request->estadoAprobacion;
        $modificarAprobacion->FECHA_REVISION = $fechaRevision;
        $modificarAprobacion->RESPUESTA = $request->respuesta;

        $modificarAprobacion->save();


        $recursoGoogle = RecursoGoogle::where('ID_RECURSO', $modificarAprobacion->ID_RECURSO)->select('RECURSOS_GOOGLE.*')->first();
        $usuario = Usuario::where('USUA_ID', $modificarAprobacion->ID_USUARIO_ASIGNADO)->first();
        $usuarioEnviar = Usuario::where('USUA_ID', $modificarAprobacion->ID_USUARIO_SOLICITO)->first();

        //Enviamos correo de aprobación
        switch ($request->estadoAprobacion) {
            case 2:
                $aprobacion = "APROBADO";
                break;

            case 3:
                $aprobacion = "RECHAZADO";
                break;

            case 4:
                $aprobacion = "OBSERVADO";
                break;

            default:
                break;
        }


        try{

            //Obtener cuerpo template
            $Template = histoActividadController::GetTemplateEmail(53);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            //obtener nota confidencial

            $TemplateNote = histoActividadController::GetTemplateEmail(2);
            $templateConfidencialNote = $TemplateNote->FORC_FORMATO;

            $TemplateCuerpo = str_replace(["#NAME","#APROBACION","#USUARIO","#OBS"],[$recursoGoogle->NAME,$aprobacion, $usuario->USUA_NOMBRE, $request->respuesta], $TemplateCuerpo);
            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
            EnviarCorreo($usuarioEnviar->USUA_LOGIN,$Asunto, $TemplateHtml);

        }catch(Exception $ex){ }


   }



   public function historialAprobaciones($ID_RECURSO) {

            $historialAprobaciones = AprobacionGoogle::where('ID_RECURSO', $ID_RECURSO)
            ->join('TIPO_APROBACION_GOOGLE' , 'APROBACIONES_GOOGLE.ID_TIPO_APROBACION', 'TIPO_APROBACION_GOOGLE.ID_TIPO_APROBACION')
            ->join('usuario as usuaAsig','APROBACIONES_GOOGLE.ID_USUARIO_ASIGNADO', 'usuaAsig.USUA_ID')
            ->join('usuario as usuaSol','APROBACIONES_GOOGLE.ID_USUARIO_SOLICITO', 'usuaSol.USUA_ID')
            ->join('ESTADO_APROBACION_GOOGLE', 'APROBACIONES_GOOGLE.ID_ESTADO_APROBACION', 'ESTADO_APROBACION_GOOGLE.ID_ESTADO_APROBACION')
            ->whereIn('APROBACIONES_GOOGLE.ID_ESTADO_APROBACION',[2,3,4])->select('APROBACIONES_GOOGLE.*', 'usuaAsig.USUA_NOMBRE AS USUA_ASIG','usuaSol.USUA_NOMBRE AS USUA_SOL', 'TIPO_APROBACION_GOOGLE.*', 'ESTADO_APROBACION_GOOGLE.*')->get();



            return view('main.aprobaciones_google_drive.historial_aprobacion_recurso.historial-aprobacion_recurso_index' , compact('historialAprobaciones'));

   }



   public function historialAprobacionesFile($basename) {

        $recurso = RecursoGoogle::where('BASENAME', $basename)->first();


        $historialAprobaciones = AprobacionGoogle::where('ID_RECURSO', $recurso->ID_RECURSO)
        ->join('TIPO_APROBACION_GOOGLE' , 'APROBACIONES_GOOGLE.ID_TIPO_APROBACION', 'TIPO_APROBACION_GOOGLE.ID_TIPO_APROBACION')
        ->join('usuario as usuaAsig','APROBACIONES_GOOGLE.ID_USUARIO_ASIGNADO', 'usuaAsig.USUA_ID')
        ->join('usuario as usuaSol','APROBACIONES_GOOGLE.ID_USUARIO_SOLICITO', 'usuaSol.USUA_ID')
        ->join('ESTADO_APROBACION_GOOGLE', 'APROBACIONES_GOOGLE.ID_ESTADO_APROBACION', 'ESTADO_APROBACION_GOOGLE.ID_ESTADO_APROBACION')
        ->whereIn('APROBACIONES_GOOGLE.ID_ESTADO_APROBACION',[2,3,4])->select('APROBACIONES_GOOGLE.*', 'usuaAsig.USUA_NOMBRE AS USUA_ASIG','usuaSol.USUA_NOMBRE AS USUA_SOL', 'TIPO_APROBACION_GOOGLE.*', 'ESTADO_APROBACION_GOOGLE.*')->get();



        return view('main.aprobaciones_google_drive.historial_aprobacion_recurso.historial-aprobacion_recurso_index' , compact('historialAprobaciones'));

}


   public function indexAprobaciones() {

            $user = Session::get("id_usuario");
            $estadoAprobacion = EstadoAprobacion::all();
            $tipoAprobacion = TipoAprobacionGoogle::all();
            $usuarios = Usuario::where('USUA_ACTIVO', 1)->where('TIPO_ID', 'I')->select('usuario.*')->get();
            $aprobaciones = $this->getAprobaciones();
            $aprobaciones = $aprobaciones->where('APROBACIONES_GOOGLE.ID_USUARIO_ASIGNADO', $user);
            $aprobaciones = $aprobaciones->paginate(10)->withPath(route('aprobacion.buscador'));

            return view('main.aprobaciones_google_drive.mis_aprobaciones.misAprobaciones', compact('aprobaciones', 'estadoAprobacion', 'tipoAprobacion', 'usuarios'));

   }


   public function editarRecurso($basename) {

        $urlEdicionDocumento = "https://docs.google.com/document/d/".$basename."/edit" ;

        return $urlEdicionDocumento;


   }


   public function visualizarRecursoAprobacion($idRecurso) {

        $recursoGoogle = RecursoGoogle::where('ID_RECURSO', $idRecurso)->first();

        $urlEdicionDocumentoAprobacion = "https://docs.google.com/document/d/".$recursoGoogle->BASENAME."/edit";

        return $urlEdicionDocumentoAprobacion;

   }


   public function getAprobaciones() {

        return  AprobacionGoogle::join('TIPO_APROBACION_GOOGLE' , 'APROBACIONES_GOOGLE.ID_TIPO_APROBACION', 'TIPO_APROBACION_GOOGLE.ID_TIPO_APROBACION')
                ->join('RECURSOS_GOOGLE', 'APROBACIONES_GOOGLE.ID_RECURSO', 'RECURSOS_GOOGLE.ID_RECURSO')
                ->join('ESTADO_APROBACION_GOOGLE', 'APROBACIONES_GOOGLE.ID_ESTADO_APROBACION', 'ESTADO_APROBACION_GOOGLE.ID_ESTADO_APROBACION')
                ->join('usuario','APROBACIONES_GOOGLE.ID_USUARIO_SOLICITO', 'usuario.USUA_ID')
                ->select('APROBACIONES_GOOGLE.*','TIPO_APROBACION_GOOGLE.*','RECURSOS_GOOGLE.*', 'ESTADO_APROBACION_GOOGLE.*', 'usuario.*');

   }


   public function buscador($tipoAprobacion = 0,$usuario = 0, $fechaSolicitud = 0, $fechaRevision = 0,$estadoAprobacion = 0 ,$palabra = '') {

            $query = $palabra;
            $aprobaciones = $this->getAprobaciones();

            if($tipoAprobacion > 0){
                $aprobaciones = $aprobaciones->where('TIPO_APROBACION_GOOGLE.ID_TIPO_APROBACION', $tipoAprobacion);

            }

            if($usuario > 0) {
                $aprobaciones = $aprobaciones->where('usuario.USUA_ID', $usuario);

            }

            if(str_contains($fechaSolicitud, '-') ) {
                $aprobaciones = $aprobaciones->where('APROBACIONES_GOOGLE.FECHA_SOLICITUD','>=',$fechaSolicitud);

            }


            if(str_contains($fechaRevision, '-') ) {
                $aprobaciones = $aprobaciones->where('APROBACIONES_GOOGLE.FECHA_REVISION','<=',$fechaRevision);

            }

            if($estadoAprobacion > 0){
                $aprobaciones = $aprobaciones->where('ESTADO_APROBACION_GOOGLE.ID_ESTADO_APROBACION', $estadoAprobacion);

            }

            if($palabra){
                $aprobaciones = $aprobaciones->where(function($consulta) use ($query) {
                    $consulta->where('RECURSOS_GOOGLE.NAME', 'LIKE','%'.$query.'%');
                });
            }


            $aprobaciones = $aprobaciones->paginate(10)->withPath(route('aprobacion.buscador', [$tipoAprobacion ,$usuario , $fechaSolicitud , $fechaRevision ,$estadoAprobacion ,$palabra ]));


            return view('main.aprobaciones_google_drive.mis_aprobaciones.misAprobaciones-data', compact('aprobaciones'));
}



//PROCESOS DE INTERACCION CON GOOGLE DRIVE

    //CREAR UN DIRECTORIO EN LA RAIZ TOMANDO COMO REFERENCIA EL ID DEL PROYECTO
    public function createDriveDirectory($idProyecto, $modificacion) {


        if($modificacion == 1) {

            $proyectoCrear = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
            $proyectoCrearNombre= $proyectoCrear->PROY_INICIALIDENTIFICADOR . $proyectoCrear->PROY_IDENTIFICADOR . "-". $proyectoCrear->PROY_ANIOIDENTIFICADOR . "-MOD" ."(".$idProyecto.")";
            $crearRecurso =   Storage::disk("google")->makeDirectory($proyectoCrearNombre);

        } else {

            $proyectoCrear = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
            $proyectoCrearNombre= $proyectoCrear->PROY_INICIALIDENTIFICADOR . $proyectoCrear->PROY_IDENTIFICADOR . "-". $proyectoCrear->PROY_ANIOIDENTIFICADOR;
            $crearRecurso =   Storage::disk("google")->makeDirectory($proyectoCrearNombre);


        }

      if($crearRecurso) {

                    $contents = collect(Storage::disk("google")->listContents('/', false));

                    $dir = $contents->where('type', '=', 'dir')
                    ->where('filename', '=', $proyectoCrearNombre)
                    ->first();

                    //creación de estructura en cada directorio generado
                        $this->createStructure($dir['path']);

                    //guardando recurso google en sea

                        $this->guardarRecursoGoogleSea($dir, $idProyecto);

     }

            return $dir;

    }


    public function buscarPath($valor) {

        $contents = collect(Storage::disk("google")->listContents('/', false));

        $dir = $contents->where('type', '=', 'dir')
                    ->where('filename', '=', $valor)
                    ->first();


     return $dir;
    }

   //crear estructura en directorio generado
    public function createStructure($pathDirectorio) {

        Storage::disk("google")->makeDirectory($pathDirectorio.'/CATEGORIZACION');
        Storage::disk("google")->makeDirectory($pathDirectorio.'/CONSULTA_PUBLICA');
        Storage::disk("google")->makeDirectory($pathDirectorio.'/DOCUMENTOS');
        Storage::disk("google")->makeDirectory($pathDirectorio.'/FIANZAS');
        Storage::disk("google")->makeDirectory($pathDirectorio.'/OBSERVACIONES');
        Storage::disk("google")->makeDirectory($pathDirectorio.'/RESOLUCIONES');

    }


    public function guardarRecursoGoogleSea($recurso, $idProyecto) {

        $recursoGoogleSea = new RecursoGoogle();

        $recursoGoogleSea->PROY_ID = $idProyecto;
        $recursoGoogleSea->NAME = $recurso['name'];
        $recursoGoogleSea->TYPE= $recurso['type'];
        $recursoGoogleSea->PATH= $recurso['path'];
        $recursoGoogleSea->FILENAME = $recurso['filename'];
        $recursoGoogleSea->EXTENSION = $recurso['extension'];
        $recursoGoogleSea->TIMESTAMP = $recurso['timestamp'];
        //$recursoGoogleSea->MIMETYPE = $recurso['mimetype'];
        $recursoGoogleSea->ZIZE = $recurso['size'];
        $recursoGoogleSea->DIRNAME = $recurso['dirname'];
        $recursoGoogleSea->BASENAME = $recurso['basename'];

        $recursoGoogleSea->save();

    }


    public static function guardarRecursoFileGoogleSea($recurso) {

        $recursoGoogleSea = new RecursoGoogle();

        $recursoGoogleSea->NAME = $recurso['name'];
        $recursoGoogleSea->TYPE= $recurso['type'];
        $recursoGoogleSea->PATH= $recurso['path'];
        $recursoGoogleSea->FILENAME = $recurso['filename'];
        $recursoGoogleSea->EXTENSION = $recurso['extension'];
        $recursoGoogleSea->TIMESTAMP = $recurso['timestamp'];
        $recursoGoogleSea->TIMESTAMP = $recurso['mimetype'];
        $recursoGoogleSea->ZIZE = $recurso['size'];
        $recursoGoogleSea->DIRNAME = $recurso['dirname'];
        $recursoGoogleSea->BASENAME = $recurso['basename'];

        $recursoGoogleSea->save();

    }


    //RUTINA PARA VINCULACIONES DE USUARIOS SEA CON RECURSOS GOOGLE

    public static function vincularRecursoDriveUser($email,$recurso) {

         $usuarioVincular = Usuario::where('USUA_LOGIN', $email)->select('usuario.*')->first();
         $recursoVincular = RecursoGoogle::where('PROY_ID', $recurso->PROY_ID)->select('RECURSOS_GOOGLE.*')->first();


         //validamos que el usuario que se va a vincular no esté vinculado ya al recurso
         $recursoGoogleUsuario = RecursoGooglePorUsuario::where('ID_RECURSO', $recursoVincular->ID_RECURSO)->where('USUA_ID', $usuarioVincular->USUA_ID)->get();

         if(count($recursoGoogleUsuario) == 0 && $usuarioVincular != "" && $recursoVincular != "") {


            $vincularRecursoGoogle = new RecursoGooglePorUsuario();
            //se guarda la vinculación del recurso en SEA
            $vincularRecursoGoogle->ID_RECURSO = $recursoVincular->ID_RECURSO;
            $vincularRecursoGoogle->USUA_ID = $usuarioVincular->USUA_ID;
            $vincularRecursoGoogle->ACTIVO = 1;
            $vincularRecursoGoogle->save();

            //se envía vinculación en google drive
            self::shareWithEmail($recursoVincular->PATH, $usuarioVincular->USUA_LOGIN);


         } else {

            $recursoGoogleUsuario = RecursoGooglePorUsuario::where('ID_RECURSO', $recursoVincular->ID_RECURSO)->where('USUA_ID', $usuarioVincular->USUA_ID)->first();
            $recursoGoogleUsuario ->ACTIVO = 1;
            $recursoGoogleUsuario->save();

            self::shareWithEmail($recursoVincular->PATH, $usuarioVincular->USUA_LOGIN);

         }

    }


    //obtenemos listado de usuario vinculados al proyecto SEA para vincularlos con recurso Google

    public static function getUsuariosVinculadosProyectoSea($idProyecto) {

        $evaluaciones = Evaluacion::where('PROY_ID', $idProyecto)->select('evaluacion.*')->get();
        Log::info($evaluaciones);
        $tecnicosProyectoPorEvaluacion = [];
        $identificadoresTecnicos = [];

        //procesamos las evaluaciones
        foreach($evaluaciones as $evaluacion) {

            $tecnicosProyectoPorEvaluacion [] = TecnicoProyecto::where('EVAL_ID', $evaluacion->EVAL_ID)->where('TECP_ACTIVO', 1)->whereIn('TIPA_ID',[1,2,9,10,11,12])->select('tecnico_proyecto.TECN_ID')->get();


        }

        Log::info($tecnicosProyectoPorEvaluacion);


    //recorremos los resultados obtenidos

        foreach($tecnicosProyectoPorEvaluacion as $tecnicosProyecto) {

            for($i=0; $i<count($tecnicosProyecto); $i++) {
                $identificadoresTecnicos[] = $tecnicosProyecto[$i]->TECN_ID;
            }

        }

     $resultado = array_unique($identificadoresTecnicos);


     //return $resultado;

     self::getInfoUsuarioVincular($resultado,$idProyecto);


    }



    //obtenemos información de cada usuario a vincular
    public static function getInfoUsuarioVincular($tecnicos, $idProyecto) {

        $recursoGoogleVincular =  RecursoGoogle::where('PROY_ID', $idProyecto)->select('RECURSOS_GOOGLE.*')->first();
        Log::info($recursoGoogleVincular);

        for($i=0; $i<count($tecnicos); $i++) {

            $tecnicosOperar = Tecnicos::where('TECN_ID', $tecnicos[$i])->select('tecnico.*')->first();
            $usuarioOperar = Usuario::where('USUA_ID', $tecnicosOperar->USUA_ID)->select('usuario.*')->first();

            self::vincularRecursoDriveUser($usuarioOperar->USUA_LOGIN, $recursoGoogleVincular);

        }

    }


    //Desvincular usuario de directorio para no visualizar en SEA
    public static function desvincularUsuarioDirectorioDrive($idTecnico, $idProyecto) {

        $recursoGoogle = RecursoGoogle::where('PROY_ID', $idProyecto)->select('RECURSOS_GOOGLE.*')->first();
        $tecnicoProyecto = Tecnicos::where('TECN_ID', $idTecnico)->select('tecnico.*')->first();

        $recursoGoogleUsuarioDesvincular = RecursoGooglePorUsuario::where('ID_RECURSO', $recursoGoogle->ID_RECURSO)->where('USUA_ID', $tecnicoProyecto->USUA_ID)->first();

        if($recursoGoogleUsuarioDesvincular != "") {

            $recursoGoogleUsuarioDesvincular ->ACTIVO = 0;
            $recursoGoogleUsuarioDesvincular->save();

        }else{

            return 0;
        }


    }


       //MOSTRAR CARPETAS POR USUARIO EN SEA
    public function cargarDirectoriosDriveSea() {

        $user = Session::get("id_usuario");
        $directoriosAsignadosDrive = RecursoGooglePorUsuario::where('USUA_ID', $user)->join('RECURSOS_GOOGLE', 'RECURSOS_GOOGLE.ID_RECURSO', 'RECURSOS_GOOGLE_POR_USUARIO.ID_RECURSO')->where('RECURSOS_GOOGLE_POR_USUARIO.ACTIVO', 1)->select('RECURSOS_GOOGLE.*')->get();

        return $directoriosAsignadosDrive;


    }

    //esta rutina nos permite validar en cada parte del proceso del proyecto si será documentos automatizados.
    public static function validarAutomatizacionGoogle($idProyecto) {

        $proyecto = Proyecto::where('PROY_ID', $idProyecto)->select('AUTOMATIZACION_GOOGLE')->first();

        return $proyecto->AUTOMATIZACION_GOOGLE;

    }



    //GENERAR ARCHIVOS EN DIRECTORIOS
    public static function createGoogleFile($subdirectorio, $nombreArchivo, $tipoDoc, $idProyecto) {
         LOG::INFO($idProyecto);
        //obteniendo path dependiendo idProyecto
        $path = RecursoGoogle::where('PROY_ID', $idProyecto)->select('RECURSOS_GOOGLE.*')->first();

        //gestion de subdirectorios
        $subdirectories = collect(Storage::disk("google")->listContents($path->PATH, false))
        ->where('type', '=', 'dir');


        //recorremos $subdirectorios para encontrar el  $subdirectorio donde queremos escribir el archivo
         $pathSubDir = "";
         $pathCompleto = "";

        for($i=0; $i< count($subdirectories); $i++) {

            if($subdirectories[$i]['filename'] == $subdirectorio) {

                $pathSubDir = $subdirectories[$i]['basename'] ;
                $pathCompleto = $subdirectories[$i]['path'] ;
            }

        }

       $contenidoModificado = self::generarDocumentoPorPlantilla($tipoDoc,$idProyecto);

       $guardarValor =  self::createFileGoogle($contenidoModificado,$pathSubDir,"documento", $nombreArchivo);

       $archivoGuardado = "";
       if($guardarValor) {
            //obtenemos archivo guardado en drive dentro de carpeta
            $archivoGuardado = $contents = collect(Storage::disk("google")->listContents($pathCompleto, false))->where('filename', '=', $nombreArchivo)->first();

            //guardamos recurso en sea
            self::guardarRecursoFileGoogleSea($archivoGuardado);

       }

       return $guardarValor;
    }



    public static function generarDocumentoPorPlantilla($tipoDoc,$idProyecto) {

        $urlPlantilla = PlantillaDocumentoGoogle::find($tipoDoc)->select('PLANTILLA_DOCUMENTO_GOOGLE.*')->first();
        $fileContent = file_get_contents($urlPlantilla->URL_PLANTILLA);
        $rutaTemporal = tempnam(sys_get_temp_dir(), 'docx');
        file_put_contents($rutaTemporal, $fileContent);

        $templateProcessor = new TemplateProcessor($rutaTemporal);

        //procesando imagen
        $urlImagen = "https://documentos-varios.s3.amazonaws.com/popup.jpg";
        $imagen = file_get_contents($urlImagen);
        $rutaImagenTemp = tempnam(sys_get_temp_dir(), 'popup');

        file_put_contents($rutaImagenTemp, $imagen);

        switch ($tipoDoc) {
            case 1:
                    $datosConsultaPublica = self::getDataDocumentoPlantilla($tipoDoc,$idProyecto);

                    $templateProcessor->setValue('correspondencia', $datosConsultaPublica['correspondencia']);
                    $templateProcessor->setValue('contacto', $datosConsultaPublica['infoTitularDatos']['contacto']->TITD_CELULAR);
                    $templateProcessor->setValue('correoElectronico', $datosConsultaPublica['infoTitularDatos']['contacto']->TITD_CORREO);
                    $templateProcessor->setValue('fecha', $datosConsultaPublica['fecha']);
                    //$templateProcessor->setValue('representanteLegal', $datosConsultaPublica['infoTitularDatos']['representanteLegal']->TITD_NOMBRE . " " .$datosConsultaPublica['infoTitularDatos']['representanteLegal']->TITD_APELLIDO);
                    //$templateProcessor->setValue('apellidos', $datosConsultaPublica['infoTitularDatos']['representanteLegal']->TITD_APELLIDO);
                    $templateProcessor->setValue('nombreProyecto', $datosConsultaPublica['infoProyecto']->PROY_NOMBRE);
                    $templateProcessor->setValue('departamento', $datosConsultaPublica['ubicacionGeografica']['departamento']);
                    $templateProcessor->setValue('municipio', $datosConsultaPublica['ubicacionGeografica']['municipio']);
                    $templateProcessor->setValue('inicialesTecnico', $datosConsultaPublica['inicialesTecnico']);
                    $templateProcessor->setValue('ubicacionProyecto', $datosConsultaPublica['infoProyecto']->PROY_UBICACION);
                    $templateProcessor->setImageValue('codigo', array('path' => $rutaImagenTemp, 'width' => 100, 'height' => 100));

                    $filepath = $templateProcessor->save();

                    $contenidoModificado = file_get_contents($filepath);

                    break;

            case 2:
                break;

            case 3:
                 $datosImportacionSustancias = self::getDataDocumentoPlantilla($tipoDoc,$idProyecto);

                break;
        }

        return $contenidoModificado;

    }


    public static function getDataDocumentoPlantilla($tipoDoc,$idProyecto) {
            $añoActual = Carbon::now()->year;
        //DATOS GENERALES
            $informacionProyecto = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
            $titular = Titulares::where('TITU_ID', $informacionProyecto->TITU_ID)->select('titular.*')->first();
            $informacionTitular  = self::getInfoTitular($titular);
            $fechaActual = Carbon::now();
            $fechaDocumento = $fechaActual->isoFormat('dddd D MMMM \d\e\l YYYY');
            $municipio = Municipios::where('MUNI_ID', $informacionProyecto->MUNI_ID )->select('municipio.*')->first();
            $departamento = Departamentos::where('DEPA_ID', $municipio->DEPA_ID)->select('departamento.*')->first()->DEPA_NOMBRE;
            $evaluacionActiva = Evaluacion::where('PROY_ID', $informacionProyecto->PROY_ID)->where('EVAL_ACTIVO', 1)->select('evaluacion.*')->first();
            $correspondencia = ConsultaPublica::where('EVAL_ID',$evaluacionActiva->EVAL_ID)->select('consulta_publica.*')->first();
            $inicialesTecnico = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('usuario.*')->first();
            $informacionResolucionNum = null;
            $informacionResolucionNumAnio = null;

        //DATOS ESPECIFICOS
            switch($tipoDoc){
               case 1:
                    break;

               case 2:

                    break;

               case 3:

                    $numeroResolucion = NumeroCorrelativo::where('NUMC_INICIAL', 'R')->where('NUMC_ANIO',$añoActual)->select('NUMC_CORRELATIVO','NUMC_ANIO', 'NUMC_ID')->first();
                    $actualizarNumCorrelativo = NumeroCorrelativo::where('NUMC_ID',$numeroResolucion->NUMC_ID)->select('numero_correlativo.*')->first();
                    $actualizarNumCorrelativo->NUMC_CORRELATIVO = $numeroResolucion->NUMC_CORRELATIVO + 1;
                    $actualizarNumCorrelativo->save();
                    $informacionResolucionNum = $numeroResolucion->NUMC_CORRELATIVO;
                    $informacionResolucionNumAnio = $numeroResolucion->NUMC_ANIO;
                    break;
            }


            if(is_null($correspondencia->COD_CORRESPONDENCIA_CP)) {

                $correspondencia = "[La correspondencia no se encontró en sistema, porfavor agregar aquí]";
            }

            $datos = ['infoTitularDatos' => $informacionTitular,
                      'infoProyecto' => $informacionProyecto,
                      'infoTitular' => $titular,
                      'fecha' => $fechaDocumento,
                      'ubicacionGeografica'=>['municipio'=> $municipio->MUNI_NOMBRE, 'departamento'=> $departamento],
                      'correspondencia' => $correspondencia->COD_CORRESPONDENCIA_CP,
                      'inicialesTecnico' => $inicialesTecnico->INICIALES_NOMBRE,
                      'resolucion' => ['numc'=>$informacionResolucionNum,'anio'=>$informacionResolucionNumAnio]
                ];

          //  $datos = json_encode($datos);

            return $datos;

    }


    public function getDataNotaDeObservacionesPlantilla($idProyecto) {


    }




    public static function getInfoTitular($titular) {


            switch ($titular->TIPE_ID) {
                //Persona Jurídica
                case 1:

                        return self::getInfoTitularTipo($titular);

                    break;

                //Persona Natural
                case 2:
                        $infoContactoTitular = Titular_Datos::where('TITU_ID', $titular->TITU_ID)->where('titular_datos.TITDA_ID', 1)->select('titular_datos.*')->first();
                        return ['contacto' => $infoContactoTitular];
                    break;


                //Persona Extranjera
                case 3:

                        return self::getInfoTitularTipo($titular);

                    break;


                //Municipalidad
                case 4:

                        return self::getInfoTitularTipo($titular);

                    break;

                //Gubernamental
                case 5:

                        return self::getInfoTitularTipo($titular);

                    break;


                //Autónoma
                case 6:
                        return self::getInfoTitularTipo($titular);

                    break;
            }

    }


    public static function getInfoTitularTipo($titular) {

        $infoContactoTitular = Titular_Datos::where('TITU_ID', $titular->TITU_ID)->where('titular_datos.TITDA_ID', 1)->select('titular_datos.*')->first();
        $infoRepresentanteLegalTitular = Titular_Datos::where('TITU_ID', $titular->TITU_ID)->where('titular_datos.TITDA_ID', 2)->select('titular_datos.*')->first();

        return ['contacto'=> $infoContactoTitular, 'representanteLegal' => $infoRepresentanteLegalTitular];


    }


    //GESTION DE ARCHIVOS EN DIRECTORIOS GOOGLE



    public function solicitudFirma() {

        $solicitudesFirma = $this->getSolicitudesFirma();
        $totalTodas = count($solicitudesFirma->get());
        $totalFinalizados = count($this->getSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',1)->get());
        $totalObservados = count($this->getSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',0)->get());
        $totalAbortados = count($this->getSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',2)->get());
        $tiposDocumentos = TipoDocumentoGoogle::all();
        $solicitudesFirma = $solicitudesFirma->paginate(10)->withPath(route('solicitud.buscador'));

        return view('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirma', compact('solicitudesFirma', 'tiposDocumentos', 'totalTodas','totalFinalizados','totalObservados','totalAbortados'));
    }

    public function misDocumentosFirmados() {
        $misDocumentosFirmados = $this->getSolicitudesMisDocumentosFirmados();
        $totalFirmados= count($this->getSolicitudesMisDocumentosFirmados()->get());
        $tiposDocumentos = TipoDocumentoGoogle::all();

        $misDocumentosFirmados = $misDocumentosFirmados->paginate(10)->withPath(route('misFirmados.buscador'));

        return view('main.aprobaciones_google_drive.modulo_firma_google.misDocumentosFirmados', compact('misDocumentosFirmados','totalFirmados','tiposDocumentos'));
    }


    public function solicitudesFirmaAllMostrar() {
        $solicitudesFirmaAll = $this->getAllSolicitudesFirma();
        $totalTodas = count($solicitudesFirmaAll->get());
        $totalFinalizados = count($this->getAllSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',1)->get());
        $totalObservados = count($this->getAllSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',0)->get());
        $totalAbortados = count($this->getAllSolicitudesFirma()->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO',2)->get());
        $tiposDocumentos = TipoDocumentoGoogle::all();
        $solicitudesFirmaAll = $solicitudesFirmaAll->paginate(10)->withPath(route('solicitudesFirma.buscadorAll'));
        return view('main.aprobaciones_google_drive.modulo_firma_google.solicitudesFirmaAll', compact('solicitudesFirmaAll', 'tiposDocumentos','totalTodas','totalFinalizados','totalObservados','totalAbortados'));
    }


    public function firmarDocFec($solicitudFirmaId,$asignacion) {

        Session::put('solicitudFirma',$solicitudFirmaId);
        Session::put('asignacionFirma',$asignacion);

        $completado = AsignacionFirmaGoogle::where('ID_ASIGNACION', $asignacion)->select('COMPLETADO')->first()->COMPLETADO;

        return view('main.aprobaciones_google_drive.modulo_firma_google.firma_documento', compact('solicitudFirmaId', 'completado'));
    }


    public function  docsFirmasGerencia() {
        return 0;
    }


    public function docsParaFirma() {
        return 0;
    }


    public function docsFirmados() {

        $documentosFinalizados = $this->getDocumentosFinalizados()->whereIn('SOLICITUD_COMPLETADA',[1,2])->whereNotNull('PROCESO_FINALIZADO');
        $documentosFinalizadosTotal = count($this->getDocumentosFinalizados()->where('SOLICITUD_COMPLETADA',1)->where('PROCESO_FINALIZADO',1)->get());
        $documentosObservadosTotal = count($this->getDocumentosFinalizados()->where('SOLICITUD_COMPLETADA',2)->where('PROCESO_FINALIZADO',2)->get());
        $documentosFinalizados = $documentosFinalizados->paginate(10)->withPath(route('google.documentosFinalizados-buscador'));

        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos-finalizados', compact('documentosFinalizados', 'documentosFinalizadosTotal','documentosObservadosTotal'));
    }



    public function docsNotificar() {

        $documentosNotificar = $this->getDocumentosNotificar()->where('SOLICITUD_COMPLETADA',1)->whereNull('PROCESO_FINALIZADO');
        $totalPendientes = count($documentosNotificar->get());
        $documentosNotificar = $documentosNotificar->paginate(10)->withPath(route('google.documentosNotificar-buscador'));

        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_a_notificar', compact('documentosNotificar','totalPendientes'));
    }


    public function docsRepositorio () {
        return 0;
    }


    public function indexDocumentosAFirmar() {

        $user = Session::get("id_usuario");
        $tiposDocumentos = TipoDocumentoGoogle::all();
        $documentosAFirmarList = $this->getDocumentosAFirmar();
        $documentosAFirmarList = $documentosAFirmarList->where('ASIGNACION_FIRMAS_GOOGLE.USUA_ID', $user)->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA',1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO',1);
        $totalPendientesFirma = count($documentosAFirmarList->get());
        $documentosAFirmarList = $documentosAFirmarList->paginate(10)->withPath(route('google.docsAFirmar-buscador'));

         return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma', compact('documentosAFirmarList', 'tiposDocumentos','totalPendientesFirma'));

    }

    public function indexDocumentosAFirmarAll() {

        $tiposDocumentos = TipoDocumentoGoogle::all();
        $usuariosAsignados = AsignacionFirmaGoogle::where('PUNTERO_FIRMA', 1)->join('usuario', 'ASIGNACION_FIRMAS_GOOGLE.USUA_ID', 'usuario.USUA_ID')->select('usuario.*')->distinct()->get();
        $documentosAFirmarListAll = $this->getDocumentosAFirmarAll();
        $documentosAFirmarListAll = $documentosAFirmarListAll->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA',1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO',1);
        $documentosAFirmarListAll = $documentosAFirmarListAll->paginate(10)->withPath(route('google.docsAFirmarAll-buscador'));

         return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_all', compact('documentosAFirmarListAll', 'tiposDocumentos', 'usuariosAsignados'));

    }



    public function getDocumentosAFirmarAll() {

        return AsignacionFirmaGoogle::join('SOLICITUD_FIRMA_GOOGLE', 'ASIGNACION_FIRMAS_GOOGLE.ID_SOLICITUD_FIRMA', 'SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA')
        ->join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
        ->join('usuario', 'ASIGNACION_FIRMAS_GOOGLE.USUA_ID', 'usuario.USUA_ID')
        ->orderBy('ASIGNACION_FIRMAS_GOOGLE.FECHA_ASIGNACION' , 'desc')
        ->select('SOLICITUD_FIRMA_GOOGLE.*', 'TIPO_DOCUMENTO_GOOGLE.*','ASIGNACION_FIRMAS_GOOGLE.*', 'usuario.*');

    }




    public function getDocumentosAFirmar() {
    return AsignacionFirmaGoogle::join('SOLICITUD_FIRMA_GOOGLE', 'ASIGNACION_FIRMAS_GOOGLE.ID_SOLICITUD_FIRMA', 'SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA')
        ->join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
        ->join('usuario', 'SOLICITUD_FIRMA_GOOGLE.ID_USUARIO_SOLICITANTE', 'usuario.USUA_ID')
        ->orderBy('ASIGNACION_FIRMAS_GOOGLE.FECHA_ASIGNACION', 'desc')
        ->select(
            'SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA',
            'SOLICITUD_FIRMA_GOOGLE.NOMBRE_DOCUMENTO',
            'SOLICITUD_FIRMA_GOOGLE.COMENTARIOS',
            'SOLICITUD_FIRMA_GOOGLE.DOCUMENTO_URL',
            'TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO',
            'ASIGNACION_FIRMAS_GOOGLE.ID_ASIGNACION',

            // --- INICIO DE LA CORRECCIÓN ---
            // Se corrige 'ASIGNacion' por 'ASIGNACION' (todo en mayúsculas)
            'ASIGNACION_FIRMAS_GOOGLE.FECHA_ASIGNACION',
            // --- FIN DE LA CORRECCIÓN ---
            
            'usuario.USUA_NOMBRE' 
        );
}




    public function getDocumentosFinalizados() {

        return SolicitudFirmaGoogle::join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
               ->join('usuario','ID_USUARIO_SOLICITANTE', 'usuario.USUA_ID')
               ->select('SOLICITUD_FIRMA_GOOGLE.*', 'TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'usuario.*');

    }


    public function getSolicitudesFirma() {
    $user = Session::get("id_usuario");

    return SolicitudFirmaGoogle::query()
        ->join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', '=', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
        ->join('usuario', 'SOLICITUD_FIRMA_GOOGLE.ID_USUARIO_SOLICITANTE', '=', 'usuario.USUA_ID')
        ->where('SOLICITUD_FIRMA_GOOGLE.ID_USUARIO_SOLICITANTE', $user)
        ->select(
            'SOLICITUD_FIRMA_GOOGLE.*',
            'TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO',
            'usuario.USUA_NOMBRE as NOMBRE_SOLICITANTE'
        )
        //  LÍNEA AÑADIDA PARA ORDENAR 
        ->orderBy('SOLICITUD_FIRMA_GOOGLE.FECHA_CREACION', 'desc');
}


    public function getSolicitudesMisDocumentosFirmados() {

        $user = Session::get("id_usuario");

        return SolicitudFirmaGoogle::join('ASIGNACION_FIRMAS_GOOGLE','SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA','ASIGNACION_FIRMAS_GOOGLE.ID_SOLICITUD_FIRMA')
               ->join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
               ->join('usuario','ID_USUARIO_SOLICITANTE', 'usuario.USUA_ID')
               ->where('ASIGNACION_FIRMAS_GOOGLE.USUA_ID',$user)
               ->where('ASIGNACION_FIRMAS_GOOGLE.COMPLETADO',1)
               ->orderBy('SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA', 'desc')
               ->select('SOLICITUD_FIRMA_GOOGLE.*', 'TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'usuario.*', 'ASIGNACION_FIRMAS_GOOGLE.FECHA_ASIGNACION','ASIGNACION_FIRMAS_GOOGLE.FECHA_COMPLETADO');

    }


    public function getDocumentosNotificar() {


        return SolicitudFirmaGoogle::join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
               ->join('usuario','ID_USUARIO_SOLICITANTE', 'usuario.USUA_ID')
               ->where('SOLICITUD_FIRMA_GOOGLE.ACTIVO',1)
               ->select('SOLICITUD_FIRMA_GOOGLE.*', 'TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'usuario.*');

    }


    public function getAllSolicitudesFirma() {

        return  SolicitudFirmaGoogle::join('TIPO_DOCUMENTO_GOOGLE', 'SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', 'TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE')
               ->join('usuario','ID_USUARIO_SOLICITANTE', 'usuario.USUA_ID')
               ->leftjoin('usuario as usuaVerifico','SOLICITUD_FIRMA_GOOGLE.ID_USUARIO_VERIFICO', 'usuaVerifico.USUA_ID')
               ->where('SOLICITUD_FIRMA_GOOGLE.ACTIVO',1)
               ->orderBy('SOLICITUD_FIRMA_GOOGLE.ID_SOLICITUD_FIRMA')
               ->select('ID_SOLICITUD_FIRMA', 'NOMBRE_DOCUMENTO','TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO','DOCUMENTO_URL','COMENTARIOS','FECHA_CREACION','TOTAL_FIRMANTES','FIRMANTES_COMPLETADOS','VALIDADO','SOLICITUD_COMPLETADA','PROCESO_FINALIZADO','COMENTARIO_FINALIZACION','FECHA_FINALIZACION','usuario.USUA_NOMBRE AS USUARIO_CREO', 'usuaVerifico.USUA_NOMBRE AS USUARIO_VERIFICO');

    }

    // INICIO BUSCADORES MODULOS //

    public function buscadorSolicitudFirma($tipoDocumento = 0,$palabra = '') {

        $query = $palabra;
        $solicitudesFirma = $this->getSolicitudesFirma();

        if($tipoDocumento > 0){
            $solicitudesFirma = $solicitudesFirma->where('TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE',$tipoDocumento );
        }


        if($palabra){
            $solicitudesFirma = $solicitudesFirma->where(function($consulta) use ($query) {
                $consulta->where('TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'LIKE','%'.$query.'%')->orWhere('NOMBRE_DOCUMENTO','LIKE','%'.$query.'%');
            });
        }


        $solicitudesFirma = $solicitudesFirma->paginate(10)->withPath(route('solicitud.buscador', [$tipoDocumento,$palabra]));


        return view('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirmaData', compact('solicitudesFirma'));
    }

    public function buscadorMisDocumentosFirmados($tipoDocumento=0,$palabra='') {
        $query = $palabra;
        $misDocumentosFirmados = $this->getSolicitudesMisDocumentosFirmados();

        if($tipoDocumento > 0){
            $misDocumentosFirmados = $misDocumentosFirmados->where('TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE',$tipoDocumento);
        }

        if($palabra){
            $misDocumentosFirmados = $misDocumentosFirmados->where(function($consulta) use ($query) {
                $consulta->where('TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'LIKE','%'.$query.'%')->orWhere('NOMBRE_DOCUMENTO','LIKE','%'.$query.'%');
            });
        }

        $misDocumentosFirmados = $misDocumentosFirmados->paginate(10)->withPath(route('misFirmados.buscador',[$tipoDocumento,$palabra]));

        return view('main.aprobaciones_google_drive.modulo_firma_google.misDocumentosFirmadosData', compact('misDocumentosFirmados'));

    }



    public function buscadorDocumentosNotificar($palabraNotificarDoc = '') {

        $query = $palabraNotificarDoc;
        $documentosNotificar = $this->getDocumentosNotificar()->where('SOLICITUD_COMPLETADA',1)->whereNull('PROCESO_FINALIZADO');


        if($palabraNotificarDoc){
            $documentosNotificar = $documentosNotificar->where(function($consulta) use ($query) {
                $consulta->where('TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'LIKE','%'.$query.'%')->orWhere('NOMBRE_DOCUMENTO','LIKE','%'.$query.'%');
            });
        }


        $documentosNotificar = $documentosNotificar->paginate(10)->withPath(route('google.documentosNotificar-buscador', [$palabraNotificarDoc]));


        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_a_notificar_data', compact('documentosNotificar'));
    }


    public function buscadorDocumentosFinalizados($palabraFinalizado = '') {

        $query = $palabraFinalizado;
        $documentosFinalizados = $this->getDocumentosFinalizados()->where('SOLICITUD_COMPLETADA',1)->whereNotNull('PROCESO_FINALIZADO');


        if($palabraFinalizado) {
            $documentosFinalizados = $documentosFinalizados->where(function($consulta) use ($query) {
                $consulta->where('TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'LIKE','%'.$query.'%')->orWhere('NOMBRE_DOCUMENTO','LIKE','%'.$query.'%');
            });
        }


        $documentosFinalizados = $documentosFinalizados->paginate(10)->withPath(route('google.documentosFinalizados-buscador', [$palabraFinalizado]));


        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos-finalizados-data', compact('documentosFinalizados'));
    }





    public function buscadorSolicitudesAll($tipoDocumentoAll = 0,$palabraAll = '') {

        $query = $palabraAll;
        $solicitudesFirmaAll = $this->getAllSolicitudesFirma();

        if($tipoDocumentoAll > 0) {
            $solicitudesFirmaAll = $solicitudesFirmaAll->where('TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', $tipoDocumentoAll);
        }


        if($palabraAll) {
            $solicitudesFirmaAll = $solicitudesFirmaAll->where('TIPO_DOCUMENTO_GOOGLE.TIPO_DOCUMENTO', 'LIKE',"%$query%")
                                ->orWhere('SOLICITUD_FIRMA_GOOGLE.NOMBRE_DOCUMENTO','LIKE',"%$query%")
                                ->orWhere('usuario.USUA_NOMBRE','LIKE',"%$query%");

            }

            $solicitudesFirmaAll = $solicitudesFirmaAll->paginate(10)->withPath(route('solicitudesFirma.buscadorAll',[$tipoDocumentoAll,$palabraAll]));

        return view('main.aprobaciones_google_drive.modulo_firma_google.solicitudesFirmaAllData', compact('solicitudesFirmaAll'));
    }




    public function buscadorDocsAFirmar($tipoDocumento = 0 ,$palabra = '') {
        $user = Session::get("id_usuario");
        $query = $palabra;
        $documentosAFirmarList = $this->getDocumentosAFirmar()->where('ASIGNACION_FIRMAS_GOOGLE.USUA_ID', $user)->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA',1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO',1);

        if($tipoDocumento > 0) {
            $documentosAFirmarList = $documentosAFirmarList->where('TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', $tipoDocumento);

        }

        if($palabra) {
            $documentosAFirmarList = $documentosAFirmarList->where(function($consulta) use ($query) {
                $consulta->where('SOLICITUD_FIRMA_GOOGLE.NOMBRE_DOCUMENTO', 'LIKE','%'.$query.'%');
            });
        }


        $documentosAFirmarList = $documentosAFirmarList->paginate(10)->withPath(route('google.docsAFirmar-buscador', [$tipoDocumento,$palabra]));


        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_data', compact('documentosAFirmarList'));
    }



    public function buscadorDocsAFirmarAll($tipoDocumentoTodo = 0 ,$usuarioAsig = 0 , $palabraTodo = '') {
        $query = $palabraTodo;
        $documentosAFirmarListAll = $this->getDocumentosAFirmarAll()->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA',1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO',1);

        if($tipoDocumentoTodo > 0) {
            $documentosAFirmarListAll = $documentosAFirmarListAll->where('TIPO_DOCUMENTO_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', $tipoDocumentoTodo);

        }

        if($usuarioAsig > 0) {
            $documentosAFirmarListAll = $documentosAFirmarListAll->where('usuario.USUA_ID', $usuarioAsig);

        }

        if($palabraTodo) {
            $documentosAFirmarListAll = $documentosAFirmarListAll->where(function($consulta) use ($query) {
                $consulta->where('SOLICITUD_FIRMA_GOOGLE.NOMBRE_DOCUMENTO', 'LIKE','%'.$query.'%');
            });
        }


        $documentosAFirmarListAll = $documentosAFirmarListAll->paginate(10)->withPath(route('google.docsAFirmarAll-buscador', [$tipoDocumentoTodo,$usuarioAsig,$palabraTodo]));


        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_all_data', compact('documentosAFirmarListAll'));
    }


// FIN BUSCADORES MODULOS //


    public function loadModalAprobaRechazo($solicitudFirmaId,$tipoRechazoAprob) {


        switch ($tipoRechazoAprob) {
            case 1:
                 $Titulo = "Aprobar documento";
                break;

            case 2:
                $Titulo = "Rechazar documento";
                break;

        }

      return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_a_notificar_modal_aprobacion_rechazo', compact('solicitudFirmaId','tipoRechazoAprob', 'Titulo'));

    }



    ///INICIO ABORTAR PROCESO DE FIRMA///

    public function loadModalRechazoFirma($asignacion) {

        return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_firma_rechazar_modal', compact('asignacion'));

    }

    public function saveAbortarProcesoFirma(Request $request) {

        //identificar asignacion de firma para quitar puntero
        $asignacionActual = AsignacionFirmaGoogle::where('ID_ASIGNACION', $request->asignacion)->select('ASIGNACION_FIRMAS_GOOGLE.*')->first();
        $asignacionActual->PUNTERO_FIRMA = 0;
        $asignacionActual->save();

        //identificar solicitud de firma para finalizar el proceso
        $fechaFinalizacion = Carbon::now();
        $solicitudFirmaActualizar = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $asignacionActual->ID_SOLICITUD_FIRMA)->first();
        $solicitudFirmaActualizar->SOLICITUD_COMPLETADA = 2;
        $solicitudFirmaActualizar->ID_USUARIO_VERIFICO = $asignacionActual->USUA_ID;
        $solicitudFirmaActualizar->PROCESO_FINALIZADO = 2;
        $solicitudFirmaActualizar->COMENTARIO_FINALIZACION = $request->comentariosRechazo;
        $solicitudFirmaActualizar->FECHA_FINALIZACION = $fechaFinalizacion;
        $solicitudFirmaActualizar->save();


        //gestionar notificaciones a usuarios que ya han firmado;

        $listadoUsuariosNotificar = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA',$asignacionActual->ID_SOLICITUD_FIRMA)->where('COMPLETADO', 1)->select('USUA_ID')->get();
        $listadoCorreosNotificar = [];


        if(count($listadoUsuariosNotificar)==0) {

            $usuarioCreacion = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA',$asignacionActual->ID_SOLICITUD_FIRMA)->select('SOLICITUD_FIRMA_GOOGLE.*')->first();
            $usuarioNotificar = Usuario::where('USUA_ID', $usuarioCreacion->ID_USUARIO_SOLICITANTE)->select('USUA_LOGIN')->first()->USUA_LOGIN;
            $usuarioObservo = Usuario::where('USUA_ID', $asignacionActual->USUA_ID)->select('USUA_NOMBRE')->first()->USUA_NOMBRE;

            $this->enviarCorreosAbortarProceso($usuarioNotificar,$asignacionActual->ID_SOLICITUD_FIRMA,$request->comentariosRechazo,$usuarioObservo);

        } else {

            foreach ($listadoUsuariosNotificar as $item) {

                $listadoCorreosNotificar[] = Usuario::where('USUA_ID', $item->USUA_ID)->select('USUA_LOGIN')->first()->USUA_LOGIN;
            }

            $usuarioObservo = Usuario::where('USUA_ID', $asignacionActual->USUA_ID)->select('USUA_NOMBRE')->first()->USUA_NOMBRE;

            $this->enviarCorreosAbortarProceso($listadoCorreosNotificar,$asignacionActual->ID_SOLICITUD_FIRMA,$request->comentariosRechazo,$usuarioObservo);


        }

    }


    public function enviarCorreosAbortarProceso($listadoCorreos, $solicitud, $observaciones, $usuario) {

        $solicitudFirma = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitud)->select('SOLICITUD_FIRMA_GOOGLE.*')->first();

        //envio de correos para solicitud de firmas
        $Template = histoActividadController::GetTemplateEmail(57);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial

        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


        $TemplateCuerpo = str_replace(["#NAME","#USUARIO","#OBS"],[$solicitudFirma->NOMBRE_DOCUMENTO,$usuario,$observaciones], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
        EnviarCorreo($listadoCorreos,$Asunto, $TemplateHtml);

    }


///FIN ABORTAR PROCESO DE FIRMA///

    public function saveAprobacionRechazoDocNotificar(Request $request) {

        $solicitudFirma = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $request->solicitudFirmaId)->select('SOLICITUD_FIRMA_GOOGLE.*')->first();
        $fechaActual = Carbon::now();
        $comentario = $request->comentarioDocuNotificar;
        $user = Session::get("id_usuario");
        $correoNotificar = Usuario::where('USUA_ID', $solicitudFirma->ID_USUARIO_SOLICITANTE)->select('usuario.*')->first()->USUA_LOGIN;

        switch ($request->tipoRechazoAprob) {
            case 1:

                $solicitudFirma->ID_USUARIO_VERIFICO = $user;
                $solicitudFirma->PROCESO_FINALIZADO = 1;
                $solicitudFirma->COMENTARIO_FINALIZACION = $comentario;
                $solicitudFirma->FECHA_FINALIZACION = $fechaActual;
                $solicitudFirma->save();

                break;

            case 2:

                $solicitudFirma->ID_USUARIO_VERIFICO = $user;
                $solicitudFirma->PROCESO_FINALIZADO = 0;
                $solicitudFirma->COMENTARIO_FINALIZACION = $comentario;
                $solicitudFirma->FECHA_FINALIZACION = $fechaActual;
                $solicitudFirma->save();

                //SE ENVIA CORREO ELECTRÓNICO INFORMANDO DE LA OBSERBACIÓN DEL DOCUMENTO
                $this->envioDeCorreos(2, $correoNotificar,$solicitudFirma->ID_SOLICITUD_FIRMA);

                break;
        }

    }


    public function modalSolicitudFirma() {

        $tiposDocumentos = TipoDocumentoGoogle::all();

        $estructuras = SolicitudFirmaGoogleEstructura::all();

        return view('main.aprobaciones_google_drive.modulo_firma_google.solicitud_firma_modal', compact('estructuras', 'tiposDocumentos'));
    }

   //método para quitar tildes y caracteres de los nombres de documentos a firmar
    public function deleteCaracteresAcentos($cadena) {


		    $cadena = str_replace(
            array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
            array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
            $cadena
            );


            $cadena = str_replace(
            array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
            array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
            $cadena );


            $cadena = str_replace(
            array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
            array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
            $cadena );


            $cadena = str_replace(
            array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
            array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
            $cadena );


            $cadena = str_replace(
            array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
            array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
            $cadena );

            $cadena = str_replace(
            array('Ñ', 'ñ', 'Ç', 'ç', '='),
            array('N', 'n', 'C', 'c', '-'),
            $cadena
            );

            $cadena = str_replace(["'", '"'], '-', $cadena);

           return $cadena;
    }


   //Guardando solicitues de firma desde sea
    public function saveSolicitudFirma(Request $request) {

        $user = Session::get("id_usuario");

        $solicitudFirma = new SolicitudFirmaGoogle();

        $documentoPDF = $request->file('doc_firmar');
        $rutaTempPDF = $documentoPDF->getRealPath();
      //  $pdfConvertido = Image::make($rutaTempPDF)->setResolution(72, 72);

        //Eliminar espacios , tíldes y ñ en nombre del documento
        $nombreDocumentoEnviar = strtr($documentoPDF->getClientOriginalName(),' ','-');
        $nombreDocumentoEnviar = $this->deleteCaracteresAcentos($nombreDocumentoEnviar);

        $solicitudFirma->ID_USUARIO_SOLICITANTE = $user;
        $solicitudFirma->NOMBRE_DOCUMENTO = $nombreDocumentoEnviar;
        $solicitudFirma->ID_TIPO_DOCUMENTO_GOOGLE = $request->tipoDocumento;
        $solicitudFirma->COMENTARIOS = $request->comentarios;

        $solicitudFirma->FECHA_CREACION = Carbon::now();


        $solicitudFirma->save();

        $url = $this->saveFileBucketGoogle($documentoPDF,'SOLICITUDES-FIRMA',$solicitudFirma->ID_SOLICITUD_FIRMA, 1);

        $guardarUrlDocumento = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirma->ID_SOLICITUD_FIRMA)->first();
        $guardarUrlDocumento->DOCUMENTO_URL = $url;
        $guardarUrlDocumento->save();


    }

    public function getModalAsignacionFirma($solicitudFirmaId) {

        $asignaciones = $this->getAsignacionesFirma($solicitudFirmaId);
        $usuarios = Usuario::where('USUA_ACTIVO', 1)->where('TIPO_ID', 'I')->whereIn('TIPO_FIRMA',[1,0])->select('usuario.*')->get();
        $completado= solicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA',$solicitudFirmaId)->select('VALIDADO')->first()->VALIDADO;


        return view('main.aprobaciones_google_drive.modulo_firma_google.asignacion_firma_modal', compact('asignaciones', 'usuarios', 'solicitudFirmaId', 'completado'));


    }


    public function getModalUsuariosParaFirma() {

        $usuarios = Usuario::where('USUA_ACTIVO', 1)->where('TIPO_ID', 'I')->select('usuario.*')->get();

        return view('main.aprobaciones_google_drive.modulo_firma_google.asignacion_firma_modal_usuarios', compact('usuarios'));

    }


    public function getAsignacionesFirma($solicitudFirmaId) {

        return AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId)
              ->join('usuario', 'ASIGNACION_FIRMAS_GOOGLE.USUA_ID', 'usuario.USUA_ID')
              ->select('usuario.*', 'ASIGNACION_FIRMAS_GOOGLE.*')
              ->get();

    }

    public function getUsuarioAgregado($idAsignacion) {

        return AsignacionFirmaGoogle::where('ID_ASIGNACION', $idAsignacion)
              ->join('usuario', 'ASIGNACION_FIRMAS_GOOGLE.USUA_ID', 'usuario.USUA_ID')
              ->select('usuario.*', 'ASIGNACION_FIRMAS_GOOGLE.*')
              ->first();

    }

    public function saveUsuariosAsignacion($solicitudFirmaId, $usua_id) {

      //validar si el usuario ya existe
      $verificacionUsuario = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId )->where('ACTIVO', 1)->select('USUA_ID')->get();
      $usuarioExiste = 0;

      foreach ($verificacionUsuario as $existe) {

           if($existe->USUA_ID == $usua_id) {
             $usuarioExiste = 1;
             break;
           }

      }

      if($usuarioExiste == 0) {

                $asignacion = new AsignacionFirmaGoogle();

                //calculamos el orden de las firmas
                $listaOrdenFirma = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId)->select('ORDEN_FIRMA')->get();
                $ordenFirma = 0;
                $valorMayorOrdenFirma = [];

                if(count($listaOrdenFirma) == 0) {

                $ordenFirma = 1;

                } else {

                foreach($listaOrdenFirma as $listaFirma) {

                    $valorMayorOrdenFirma[] = $listaFirma->ORDEN_FIRMA;

                }

                $valorMayorOrden = max($valorMayorOrdenFirma);

                $ordenFirma = $valorMayorOrden + 1;

                }

                //obtener tipo de firma electrónica
                $tipoFirma = Usuario::where('USUA_ID', $usua_id)->select('TIPO_FIRMA')->first();
                Log::info($tipoFirma);

                $asignacion->ID_SOLICITUD_FIRMA = $solicitudFirmaId;
                $asignacion->USUA_ID = $usua_id;
                $asignacion->ORDEN_FIRMA = $ordenFirma;
                $asignacion->COMPLETADO = 0;
                $asignacion->TIPO_FIRMA = $tipoFirma->TIPO_FIRMA;
                $asignacion->ACTIVO = 1;

                $asignacion->save();

                return $this->getUsuarioAgregado($asignacion->ID_ASIGNACION);

      } else {

         return 0;

      }

    }

//GESTION DE DOCUMENTOS A FIRMAR//

    //validar firmantes
    public function validarFirmantes($solicitudFirmaId) {

        //comprobar asignaciones
        $asignaciones = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA',$solicitudFirmaId)->where('ACTIVO', 1)->get();

        if(count($asignaciones)==0) {
            return 0;

        } else {

            $solicitudFirmaValidar = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId)->first();
            $solicitudFirmaValidar->VALIDADO = 1;
            $solicitudFirmaValidar->TOTAL_FIRMANTES = count($asignaciones);
            $solicitudFirmaValidar->save();

            $this->calcularPunteroFirma($solicitudFirmaId);

            return 1;

        }

    }

    //Calacular el puntero de firma para ir asignando dinámicamente a los firmantes
    public function calcularPunteroFirma($solicitudFirmaId) {

       $fechaAsignacion = Carbon::now();
       $asignacionesPorFirma = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA',$solicitudFirmaId)->where('COMPLETADO', 0)->where('ACTIVO', 1)->select('ASIGNACION_FIRMAS_GOOGLE.*')->get();
       $ordenFirma = [];

       if(count($asignacionesPorFirma) == 0) {

            $solicitudFirmaCompletar = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId)->first();
            $solicitudFirmaCompletar->SOLICITUD_COMPLETADA = 1;
            $solicitudFirmaCompletar->save();


       } else {

            foreach ($asignacionesPorFirma as $asignacion ) {


                $ordenFirma[] = $asignacion->ORDEN_FIRMA;


            }

            $ordenMenor = min($ordenFirma);

            $cambiarPuntero= AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirmaId)->where('ORDEN_FIRMA',$ordenMenor)->select('ASIGNACION_FIRMAS_GOOGLE.*')->first();
            $cambiarPuntero->PUNTERO_FIRMA = 1;
            $cambiarPuntero->FECHA_ASIGNACION = $fechaAsignacion;
            $cambiarPuntero->save();

            $correoUsuario = Usuario::where('USUA_ID', $cambiarPuntero->USUA_ID)->select('usuario.*')->first()->USUA_LOGIN;

            $this->envioDeCorreos(1,$correoUsuario,$cambiarPuntero->ID_SOLICITUD_FIRMA);

       }


    }


    public function envioDeCorreos($tipo, $correo, $solicitud) {

        $documentoNombre = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitud)->select('SOLICITUD_FIRMA_GOOGLE.*')->first();

        switch ($tipo) {
            case 1:
                //envio de correos para solicitud de firmas
                $Template = histoActividadController::GetTemplateEmail(55);
                $TemplateCuerpo = $Template->FORC_FORMATO;
                $Asunto = $Template->FORC_ASUNTO;

                //obtener nota confidencial

                $TemplateNote = histoActividadController::GetTemplateEmail(2);
                $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


                $TemplateCuerpo = str_replace(["#NAME"],[$documentoNombre->NOMBRE_DOCUMENTO], $TemplateCuerpo);
                $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
                $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
                EnviarCorreo($correo,$Asunto, $TemplateHtml);

                break;

            case 2:

                //envio de correos para rechazo de documentos

                $Template = histoActividadController::GetTemplateEmail(56);
                $TemplateCuerpo = $Template->FORC_FORMATO;
                $Asunto = $Template->FORC_ASUNTO;

                //obtener nota confidencial

                $TemplateNote = histoActividadController::GetTemplateEmail(2);
                $templateConfidencialNote = $TemplateNote->FORC_FORMATO;


                $TemplateCuerpo = str_replace(["#NAME","#OBS"],[$documentoNombre->NOMBRE_DOCUMENTO,$documentoNombre->COMENTARIO_FINALIZACION], $TemplateCuerpo);
                $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
                $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
                EnviarCorreo($correo,$Asunto, $TemplateHtml);

                break;
        }

    }


// FIN DE GESTION DE DOCUMENTOS A FIRMAR//

    public function mostrarDocumentoPDF($IdSolicitudFirma) {

        $pdfURL = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $IdSolicitudFirma)->select('DOCUMENTO_URL')->first()->DOCUMENTO_URL;
        $client = new Client();
        $response = $client->get($pdfURL);
        $pdfData = base64_encode($response->getBody()->getContents());
        return response()->json(['data' => $pdfData]);


    }


    //OBTENER TODOS LOS DIRECTORIOS DE LA RAIZ
    public function listDirectories() {
        $dir = '/';
        $recursive = false;
        $contents = collect(Storage::disk("google")->listContents($dir, $recursive));

        return $contents->where('type', '=', 'dir'); // directories
    }



    //OBTENER TODOS LOS ARCHIVOS DE UN DIRECTORIO ESPECIFICO
    public function listFilesPerDirectories($nombreDirectorio) {

        $contents = collect(Storage::disk("google")->listContents('/', false));

        $dir = $contents->where('type', '=', 'dir')
           ->where('filename', '=', $nombreDirectorio)
           ->first();


        if ( ! $dir) {
            return 0;
        }


        $files = collect(Storage::disk("google")->listContents($dir['path'], false))
        ->where('type', '=', 'file');


        return $files->mapWithKeys(function($file) {
            $filename = $file['filename'].'.'.$file['extension'];
            $path = $file['path'];

            // Use the path to download each file via a generated link..
            // Storage::cloud()->get($file['path']);

            return [$filename => $path];
        });

    }



    //LISTAR LOS SUBDIRECTORIOS
    public function listSubdirectories($path) {

        Session::put('path', $path);

        $subdirectories = collect(Storage::disk("google")->listContents($path, false))
        ->where('type', '=', 'dir');

        $nombreCarpeta = RecursoGoogle::where('PATH',$path)->select('RECURSOS_GOOGLE.NAME')->first()->NAME;

        return view('main.aprobaciones_google_drive.subdiresctories_data' , compact('subdirectories', 'nombreCarpeta'));

    }


    //LISTAR LOS ARCHIVOS SUBDIRECTORIOS
    public function listFiles($pathSubDir,$subdirectoryName,$directorio) {

        $files = collect(Storage::disk("google")->listContents($pathSubDir, true))
        ->where('type', '=', 'file');

        $pathPrincipal = Session::get('path');

       return view('main.aprobaciones_google_drive.files_data' , compact('files', 'directorio', 'subdirectoryName', 'pathPrincipal'));

    }


    //COMPARTIR DIRECTORIO CON USUARIOS
    public static function shareWithEmail($path, $correoUsuario) {

        $contents = collect(Storage::disk("google")->listContents('/', false));

        Log::info($contents);

          $dir = $contents->where('type', '=', 'dir')
             ->where('path', '=', $path)
             ->first();

           $service = Storage::disk("google")->getAdapter()->getService();
           $permission = new \Google_Service_Drive_Permission();
           $permission->setRole('writer');
           $permission->setType('user');
           $permission->setEmailAddress($correoUsuario); //variable correo cambiar
          // $permission->setAllowFileDiscovery(false);
           $permissions = $service->permissions->create($dir['path'], $permission);
       return $dir;

    }


    //Rutina para guardar un documento tipo drive en google
    public static function createFileGoogle($contenido, $path, $descripcion, $nombre) {

        $service = Storage::disk("google")->getAdapter()->getService();
        $file = new \Google_Service_Drive_DriveFile();

        $file->setName($nombre);

        $file->setParents(array($path));
        $file->setDescription($descripcion);
        $file->setMimeType("application/vnd.google-apps.document");
        $resultado = $service->files->create(
            $file,
            array(
                'data' => $contenido,
            )
         );

        return $resultado;

    }

    //Rutina para guardar un documento tipo drive en google
    public static function createFileGoogleFirma($contenido, $path, $descripcion, $nombre) {

        $service = Storage::disk("google-firma")->getAdapter()->getService();
        $file = new \Google_Service_Drive_DriveFile();

        $file->setName($nombre);

        $file->setParents(array($path));
        $file->setDescription($descripcion);
        $file->setMimeType("application/pdf");
        $resultado = $service->files->create(
            $file,
            array(
                'data' => $contenido,
            )
         );

        return $resultado;

    }


    //Rutina de conversión y guardado de documentos google/word a PDF
    public function exportSavePdf($basename) {

        $recurso = RecursoGoogle::where('basename', $basename)->select('RECURSOS_GOOGLE.*')->first();

        $service = Storage::disk("google")->getAdapter()->getService();
        $documentId = $basename;

        // Solicitar la conversión del documento Word a PDF utilizando la API de Google Docs
        $response = $service->files->export($documentId, 'application/pdf', array('alt' => 'media'));
        $pdfContent = $response->getBody()->getContents();

        // Guardar el contenido del PDF en un archivo temporal
        $pdfFilePath = tempnam(sys_get_temp_dir(), 'pdf');
        file_put_contents($pdfFilePath, $pdfContent);

        $nombreDoc = $recurso->NAME."-"."(".Carbon::now().")"."=>"."PDF";


        $guardarValor = Storage::disk("google")->put($recurso->DIRNAME . "/" . $nombreDoc, file_get_contents($pdfFilePath), 'public', [
            'metadata' => [
                'mimeType' => 'application/pdf',
            ],
        ]);


        $archivoGuardado = "";
       if($guardarValor) {
            //obtenemos archivo guardado en drive dentro de carpeta
            $archivoGuardado = $contents = collect(Storage::disk("google")->listContents($recurso->DIRNAME, false))->where('filename', '=', $nombreDoc)->first();
            Log::info($archivoGuardado);

            //guardamos recurso en sea
            self::guardarRecursoFileGoogleSea($archivoGuardado);

       }


    }

    public function parametrosServidoresFirma() {

        $parametros= ParametrosServidoresFirmaElectronica::where('activo', 1)->select('parametros_servidores_firma_electronica.*')->first();
        return $parametros;

    }



    public function firmaElectronica(Request $request) {

        $client = new Client();
        $identificadorFirma = $this->generarNombreDocumento();
        $credencialesUsuario = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('ID_USUARIO_FIRMA', 'PASSWORD_USUARIO_FIRMA', 'USUA_ID', 'USUA_LOGIN', 'CODIGO_EMPLEADO','TIPO_FIRMA')->first();
        $urlIn = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $request->solicitudFirmaId)->first()->DOCUMENTO_URL;

        //0=FES , 1=FEC, 2=Sin firma
        switch($credencialesUsuario->TIPO_FIRMA==1) {

            //FIRMA SIMPLE
            case 0 :
                return $this->firmaSimple($request,$credencialesUsuario,$client,$urlIn,$identificadorFirma);
                break;
            //FIRMA CERTIFICADA
            case 1 :
                return $this->firmaCertificada($request,$credencialesUsuario,$client,$identificadorFirma,$urlIn);
                break;
            case 2 :

                break;
        }

    }


    public function saveCommentSign($idFirma, $idUsuario, $comentario) {
           $asignacionSetComment = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $idFirma)->where('USUA_ID', $idUsuario)->select('ASIGNACION_FIRMAS_GOOGLE.*')->first();
           $asignacionSetComment->COMENTARIO_FIRMA = $comentario;
           $asignacionSetComment->save();
    }


    public function finalizarProceso($url,$bucket,$request) {

        $urlGenerada = $this->saveFileBucketGoogle($url,$bucket, $request->solicitudFirmaId,2);
        $this->completarProcesoFirma(Session::get('asignacionFirma'),$urlGenerada);
        $this->calcularPunteroFirma($request->solicitudFirmaId);
        $this->saveCommentSign($request->solicitudFirmaId,Session::get("id_usuario"),$request->comentarioFirma);
        $rutaConParametro = route('google.redireccionarFirmado', ['solicitudFirma' => $request->solicitudFirmaId]);

        return $rutaConParametro;

    }

    public function generarNombreDocumento () {

       // $timestamp = now()->timestamp;
       // $codigoSeguridadAleatorio = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 15);
        $identificadorFirma = 'sea-'.generadorNombresDocumentos().'.pdf';

        return $identificadorFirma;

    }


    public function firmaSimple($request, $credencialesUsuario,$client,$urlIn,$identificadorFirma) {

        $recursoApiFes = Parametro::find(26);

        Log::info($recursoApiFes);
        $posicionFirma = explode(",", $request->position);

        if ($request->comentarioFirma == '') {
            $textoRazon = "Firma documento";
        }else {
            $textoRazon = $request->comentarioFirma;
        }

        $urlDocumento = $urlIn;
        $codigoEmpleado = $credencialesUsuario->CODIGO_EMPLEADO;
        $izquierda = $posicionFirma[0];
        $arriba = $posicionFirma[1];
        $derecha = $posicionFirma[2];
        $abajo = $posicionFirma[3];
        $numeroPagina = $request->npage + 1;
        $razon = $textoRazon;
        $correoEmpleado = $credencialesUsuario->USUA_LOGIN;
        $password = $request->pin;
        $nombreArchivo = $identificadorFirma;
        $asunto = 'FES-SEA';
        $clasificacion = 9;
        $params = [];

        $parametros = [
          'urlArchivo' => $urlDocumento,
          'codigo_empleado' => $codigoEmpleado,
          'izquierda' => $izquierda,
          'arriba' => $arriba,
          'derecha' => $derecha,
          'abajo' => $abajo,
          'NumberOfPages' => $numeroPagina ,
          'razon' => $razon,
          'correo_empleado' => $correoEmpleado,
          'contra' => $password,
          'nombrearchivo' => $nombreArchivo ,
          'asunto' =>  $asunto,
          'clasificacion' =>  $clasificacion,
        ];

        //enviar petición POST
        try {
            Log::info("Firma simple aquí, control 0");
            $response = $client->post($recursoApiFes->PARA_VALOR, [
                'json' => $parametros,

            ]);

            Log::info("Firma simple aquí, control 1");

            $body = $response->getBody();
            $data = json_decode($body, true);

            Log::info("Firma simple aquí, control 2");

            if (json_last_error() === JSON_ERROR_NONE) {
                $urlFirmado = $data['urlfirmado'];
                $estado = $data['estado'];
                $respuesta = $data['respuesta'];

                if($estado == "OK") {

                    return $this->finalizarProceso($urlFirmado,'SOLICITUDES-FIRMA',$request);

                } else {
                    throw new \Exception($respuesta);
                }

            } else {
               throw new \Exception('Error al decodificar la respuesta JSON');
            }

            Log::info("Firma simple aquí, control 3");

        } catch (\Exception $e) {
            throw new \Exception($e);
        }
    }


    public function firmaCertificada ($request,$credencialesUsuario,$client,$identificadorFirma,$urlIn) {

                    $parametrosSevidoresFirma= $this->parametrosServidoresFirma();
                    $endpointSignbox = $parametrosSevidoresFirma->url_signbox;
                    $endpointWebhook =  $parametrosSevidoresFirma->url_webhook;
                    $parametros = ParametrosFirmaCertificada::where('id_parametro', 1)->select('parametros_firma_certificada.*')->first();

                    $error = false;
                    if(is_null($credencialesUsuario->ID_USUARIO_FIRMA || is_null($credencialesUsuario->PASSWORD_USUARIO_FIRMA))) {

                        return "credenciales";

                    } else {

                        $url_out = $endpointWebhook . '?file=' . $identificadorFirma;
                        $params = [

                            'url_in' =>  $urlIn,
                            'url_out' => $url_out,
                            'env' => $parametros->env,
                            'format' => $parametros->format,
                            'username' => $credencialesUsuario->ID_USUARIO_FIRMA,
                            'password' => $credencialesUsuario->PASSWORD_USUARIO_FIRMA,
                            'pin' => $request->pin,
                            'level' => $parametros->level ,
                            'billing_username' => $parametros->billing_username,
                            'billing_password' => $parametros->billing_password,
                            'img' => $parametros->img,
                            'npage' => $request->npage,
                            'img_size' => $parametros->img_size,
                            'position' => $request->position,
                            'paragraph_format' => $parametros->paragraph_format,

                        ];

                        try {

                            $response = $client->post($endpointSignbox."api/sign/", [
                                'json' => $params,

                            ]);

                        } catch (\Exception $e) {

                                throw new \Exception($e);
                                $error = true;
                        }

                            $body = $response->getBody();

                            //verificar resultado de firma
                            $respuesta = explode("=", $body);
                            $construirEndpointResultado = $endpointSignbox."api/job/".$respuesta[1];
                            Log::info($construirEndpointResultado);

                            sleep(2);
                            $verificarResultado = $client->get($construirEndpointResultado,
                            [
                                    'headers' => [
                                        'Cache-Control'=> 'no-cache',
                                        'Pragma' => 'no-cache'
                                    ]

                            ]);

                            $respuestaVerificacion = $verificarResultado->getbody();
                            $pinincorrecto = "Pin";
                            $bloqueoPin = "locked";

                            if (Str::contains($respuestaVerificacion, $pinincorrecto)) {
                                Log::info("PIn");
                                throw new \Exception('El pin es incorrecto');

                            }elseif(Str::contains($respuestaVerificacion, $bloqueoPin)) {
                                throw new \Exception('Tu código pin se ha bloqueado');
                                Log::info("bloqueo");
                            }

                            $url = $endpointWebhook . $identificadorFirma;
                            //verificar tamaño del archivo original
                            $originalFileZize = 0;
                            $originalFileResponse = Http::head($urlIn);

                            if($originalFileResponse->successful()) {
                                $originalFileSize = $originalFileResponse->header('Content-Length');
                            }

                            if (!$originalFileSize) {
                                echo "No se pudo obtener el tamaño del archivo original.";
                                exit;
                            }

                            $maxTimeout = 60;
                            $startTime = time();

                            $response = null;

                            usleep(4000000);

                            while (time() - $startTime < $maxTimeout) {

                                $response = Http::get($url);

                                if ($response->successful() && !empty($response->body())) {

                                    $fileContent = $response->body();
                                    $fileSize = strlen($fileContent);

                                    if($fileSize >= $originalFileSize) {
                                        break;
                                    }


                                }

                            usleep(3000000);

                            }

                            if($error == false) {

                                    return $this->finalizarProceso($url,'SOLICITUDES-FIRMA',$request);

                            }

                    }

    }


    public function redireccionarFirmado($solicitudFirma) {

        $urlDocumentoFirmado = SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $solicitudFirma)->select('SOLICITUD_FIRMA_GOOGLE.*')->first()->DOCUMENTO_URL;

        return view('main.aprobaciones_google_drive.modulo_firma_google.redireccionar_documento_firmando', compact('urlDocumentoFirmado'));

    }


    public function completarProcesoFirma($asignacion,$urlGenerada) {

        Log::info($asignacion);

        $datosAsignacion = AsignacionFirmaGoogle::where('ID_ASIGNACION', $asignacion)->select('ASIGNACION_FIRMAS_GOOGLE.*')->first();
        $datosAsignacion->PUNTERO_FIRMA = 0;
        $datosAsignacion->COMPLETADO = 1;
        $datosAsignacion->FECHA_COMPLETADO = Carbon::now();
        $datosAsignacion->save();

        //calcular cantidad de firmantes completados
        $cantidadFirmantesCompletados  = AsignacionFirmaGoogle::where('ID_SOLICITUD_FIRMA', $datosAsignacion->ID_SOLICITUD_FIRMA)->where('COMPLETADO', 1)->select('ASIGNACION_FIRMAS_GOOGLE.*')->count();
        $updateCantidadFirmantesCompletados= SolicitudFirmaGoogle::where('ID_SOLICITUD_FIRMA', $datosAsignacion->ID_SOLICITUD_FIRMA)->select('SOLICITUD_FIRMA_GOOGLE.*')->first();

        //actualizar solicitud de firma
        $nombreDocumento  = basename($urlGenerada);
        $updateCantidadFirmantesCompletados->FIRMANTES_COMPLETADOS = $cantidadFirmantesCompletados;
        //$updateCantidadFirmantesCompletados->NOMBRE_DOCUMENTO = $nombreDocumento;
        $updateCantidadFirmantesCompletados->DOCUMENTO_URL = $urlGenerada;
        $updateCantidadFirmantesCompletados->save();

    }


    public function modalPinFirma($posicion, $npage, $solicitudFirmaId) {

        $tipoFirma = Usuario::where('USUA_ID', Session::get("id_usuario"))->select('TIPO_FIRMA')->first()->TIPO_FIRMA;

        return view('main.aprobaciones_google_drive.modulo_firma_google.firma_certificada_modal_pin', compact('posicion', 'npage', 'solicitudFirmaId', 'tipoFirma'));

    }



    //RUTINAS PARA FIRMA CERTIFICADA//


    ///RUTINAS PARA GESTION DE BUCKETS GOOGLE///

      public function saveFileBucketGoogle($documento, $directorioName, $subDirectorioName, $tipo) {

        $storage = new StorageClient([
            'keyFilePath' => config('services.google_cloud.key_file'),
        ]);

        $bucket = $storage->bucket('documentosea');


        switch($tipo) {
           case 1:

            //$fileName = strtr($documento->getClientOriginalName(),' ','-');
            //$fileName = $this->deleteCaracteresAcentos($fileName );
            $fileName = $this->generarNombreDocumento();
            $objectName = $directorioName.'/'.$subDirectorioName.'/'.$fileName;

            $bucket->upload(
                fopen($documento->getRealPath(), 'r'),
                ['name' => $objectName,
                'predefinedAcl' => 'publicRead'
                ]
            );

        break;

           case 2:

            $contenido = file_get_contents($documento);
            $fileName = basename($documento);
            $objectName = $directorioName.'/'.$subDirectorioName.'/'.$fileName;

            $bucket->upload(
                $contenido,
                ['name' => $objectName,
                'predefinedAcl' => 'publicRead'
                ]
            );

        break;


        }


        $url = 'https://storage.googleapis.com/' . $bucket->name() . '/' . $objectName;

        return $url;

      }



    ///RUTINAS PARA GESTION DE BUCKETS GOOGLE///


    //VALIDADOR FEC

    public function viewValidadorFEC() {
        return view('main.aprobaciones_google_drive.modulo_firma_google.validadorFEC');
    }


    // AÑADE ESTE MÉTODO NUEVO, APAULINO

/**
 * MÉTODO 2: Maneja las peticiones AJAX para filtros y paginación.
 * Devuelve únicamente el HTML de la tabla y la paginación.
 */
public function buscarMisSolicitudesAjax(Request $request)
{
    // Obtener y validar parámetros
    $tipoDocumento = (int) $request->query('tipo', 0);
    $palabra = trim($request->query('palabra'));
    if ($palabra === '') {
        $palabra = null;
    }

    // Obtener la consulta base
    $query = $this->getSolicitudesFirma();

    // Aplicar filtros
    if ($tipoDocumento > 0) {
        $query->where('sf.ID_TIPO_DOCUMENTO_GOOGLE', $tipoDocumento);
    }
    if ($palabra !== null) {
        $query->where(function ($q) use ($palabra) {
            $q->where('sf.NOMBRE_DOCUMENTO', 'like', '%' . $palabra . '%')
              ->orWhere('sf.COMENTARIOS', 'like', '%' . $palabra . '%');
        });
    }

    // Paginar resultados
    $solicitudes = $query->paginate(10);

    // Añadir parámetros a los enlaces de paginación
    $solicitudes->appends($request->except('page'));

    // Devolver la vista parcial
    return view('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirmaData', [
        'solicitudesFirma' => $solicitudes
    ])->render();
}


public function vistaMisSolicitudes(Request $request)
{
    // Obtiene la consulta base (esto ya está bien)
    $query = $this->getSolicitudesFirma();

    // Pagina los resultados iniciales
    $solicitudes = $query->paginate(10);
    
    // Configura los enlaces de paginación para que usen la ruta AJAX (esto ya está bien)
    $solicitudes->withPath(route('mis-solicitudes.ajax.buscar'))->appends($request->except('page'));

    // --- CORRECCIÓN EN LA LÓGICA DE LOS TOTALES ---
    $user_id = Session::get("id_usuario");
    
    // Consulta base para los totales, apuntando directamente al modelo
    $baseQueryTotals = SolicitudFirmaGoogle::where('ID_USUARIO_SOLICITANTE', $user_id);
    
    // Ahora, al contar, usamos el nombre completo de la columna: 'tabla.columna'
    $totalTodas = $baseQueryTotals->count();
    $totalFinalizados = (clone $baseQueryTotals)->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO', 1)->count();
    $totalObservados = (clone $baseQueryTotals)->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO', 0)->count();
    $totalAbortados = (clone $baseQueryTotals)->where('SOLICITUD_FIRMA_GOOGLE.PROCESO_FINALIZADO', 2)->count();
    
    $tiposDocumentos = TipoDocumentoGoogle::all();
    
    // Renderiza la vista principal con todos los datos necesarios
    return view('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirma', [
        'solicitudesFirma' => $solicitudes,
        'tiposDocumentos' => $tiposDocumentos,
        'totalTodas' => $totalTodas,
        'totalFinalizados' => $totalFinalizados,
        'totalObservados' => $totalObservados,
        'totalAbortados' => $totalAbortados
    ]);
}



public function vistaBandejaDeFirmas(Request $request)
{
    $user_id = Session::get("id_usuario");

    // Consulta base (usa el método que ya tenías)
    $query = $this->getDocumentosAFirmar()->where('ASIGNACION_FIRMAS_GOOGLE.USUA_ID', $user_id)->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA', 1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO', 1);

    // Totales
    $totalPendientesFirma = $query->count();
    
    // Paginación
    $documentosAFirmarList = $query->paginate(10);
    $documentosAFirmarList->withPath(route('bandeja-firmas.ajax.buscar'))->appends($request->except('page'));

    $tiposDocumentos = TipoDocumentoGoogle::all();
    
    return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma', [
        'documentosAFirmarList' => $documentosAFirmarList,
        'tiposDocumentos' => $tiposDocumentos,
        'totalPendientesFirma' => $totalPendientesFirma
    ]);
}

/**
 * Maneja las peticiones AJAX para la "Bandeja de Firmas".
 */
public function buscarEnBandejaAjax(Request $request)
{
    $user_id = Session::get("id_usuario");
    $tipoDocumento = (int) $request->query('tipo', 0);
    $palabra = trim($request->query('palabra'));
    if ($palabra === '') { $palabra = null; }

    // Consulta base
    $query = $this->getDocumentosAFirmar()->where('ASIGNACION_FIRMAS_GOOGLE.USUA_ID', $user_id)->where('ASIGNACION_FIRMAS_GOOGLE.PUNTERO_FIRMA', 1)->where('ASIGNACION_FIRMAS_GOOGLE.ACTIVO', 1);

    // Aplicar filtros
    if ($tipoDocumento > 0) {
        $query->where('SOLICITUD_FIRMA_GOOGLE.ID_TIPO_DOCUMENTO_GOOGLE', $tipoDocumento);
    }
    if ($palabra !== null) {
        $query->where(function ($q) use ($palabra) {
            $q->where('SOLICITUD_FIRMA_GOOGLE.NOMBRE_DOCUMENTO', 'like', '%' . $palabra . '%')
              ->orWhere('SOLICITUD_FIRMA_GOOGLE.COMENTARIOS', 'like', '%' . $palabra . '%');
        });
    }

    // Paginación
    $documentosAFirmarList = $query->paginate(10);
    $documentosAFirmarList->appends($request->except('page'));

    // Devolver la vista parcial
    return view('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_data', [
        'documentosAFirmarList' => $documentosAFirmarList
    ])->render();
}




}


