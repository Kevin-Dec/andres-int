<?php

namespace App\Http\Controllers;

use App\Models\Categorizacion;
use App\Models\ConsultaPublica;
use App\Models\Documento;
use App\Models\Evaluacion;
use App\Models\HistorialActividad;
use App\Models\Observacion;
use App\Models\Parametro;
use App\Models\Proyecto;
use App\Models\SolicitudFianza;
use App\Models\TipoDocumento;
use App\Models\Usuario;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Symfony\Component\VarDumper\Cloner\Data;

class avisoNotiController extends Controller
{
    public function index(){

        $Notificaciones = $this->GetInfoData();
        $baseUrlD = Session::get('url_docs'). '/PROYECTOS';
        $Url = Session::get('url_docs');
        $baseUrl = $baseUrlD;
        $Pagina = 1;
        $Busqueda = '';

        return view('main.aviso_notificacion.index', compact('Notificaciones','Pagina','Busqueda','baseUrl','baseUrlD'));
    }

    public function GetInfoData($Pagina = 1, $Palabra = ''){

        $queryResolucion = 'select eval_migrado as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, EVAL_FECHAACTIVIDAD as FECHA, PROY_NOMBRE, e.EVAL_ID as ID, concat(TIPR_RESPUESTA, ": ", EVAL_NOTA) as NOTAS, EVAL_RESPUESTAAPROBACION AS APROBADO, EVAL_RESPUESTAADJUNTO as ADJUNTO, concat("Proceso: ",CATE_NOMBRE) as CATEGORIA, "RESOLUCION_DEL_PROYECTO" as TIPO, TIPR_RESPUESTA AS SUB_TIPO, e.TIPR_ID as ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from evaluacion e inner join tipo_respuesta tr on tr.TIPR_ID = e.TIPR_ID inner join categorizacion c on e.CATE_ID = c.CATE_ID inner join proyecto p on p.PROY_ID = e.PROY_ID where (EVAL_ACTIVO = 1 and e.ESTD_ID = 2)';
        $CorreFianza = 'select SOLF_MIGRADA as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, SOLF_FCAPROBADO AS FECHA, PROY_NOMBRE, sf.SOLF_ID AS ID, "" as NOTAS, SOLF_CAPROBADA AS APROBADO, SOLF_CADJUNTO AS  ADJUNTO, concat("Proceso: ",CATE_NOMBRE) as CATEGORIA, "NOTA_CORRECCION_DE_FIANZA" as TIPO, "" as SUB_TIPO, e.PROY_ID as ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from solicitud_fianza sf inner join evaluacion e on e.EVAL_ID = sf.EVAL_ID inner join proyecto p on p.PROY_ID = e.PROY_ID inner join categorizacion c on e.CATE_ID = c.CATE_ID where (SOLF_ACTIVO = 1 and CESTADODOC_ID = 2)';
        $Fianzas = ' select SOLF_MIGRADA as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, SOLF_FCREACION AS FECHA, PROY_NOMBRE, sf.SOLF_ID AS ID, SOLF_NOTAS as NOTAS, SOLF_APROBADA AS APROBADO, SOLF_ADJUNTO AS ADJUNTO , concat("Proceso: ", CATE_NOMBRE) AS CATEGORIA, "NOTA_SOLICITUD_DE_FIANZA" AS TIPO, "" as SUB_TIPO, e.PROY_ID as ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from solicitud_fianza sf inner join evaluacion e on e.EVAL_ID = sf.EVAL_ID inner join proyecto p on p.PROY_ID = e.PROY_ID inner join categorizacion c on e.CATE_ID = c.CATE_ID where (SOLF_ACTIVO = 1 and sf.ESTD_ID = 2)';
        $Consultas = 'select CONP_MIGRADO as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, CONP_FCREACION AS FECHA, PROY_NOMBRE, cp.CONP_ID AS ID, concat("Tipo de consulta publica ", CONP_TIPO , ": " , CONP_NOTAS) AS NOTAS, CONP_APROBADA AS APROBADO, CONP_ADJUNTO AS ADJUNTO, concat("Proceso: ", CATE_NOMBRE) as CATEGORIA, "NOTA_DE_CONSULTA_PUBLICA" as TIPO, "" AS SUB_TIPO, e.PROY_ID AS ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from consulta_publica cp inner join evaluacion e on e.EVAL_ID = cp.EVAL_ID inner join proyecto p on p.PROY_ID = e.PROY_ID inner join categorizacion c on e.CATE_ID = c.CATE_ID where (CONP_ACTIVO = 1 and cp.ESTD_ID = 2)';
        $Observaciones = 'select obse_migrado as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, OBSE_FCREACION as FECHA, PROY_NOMBRE, o.OBSE_ID AS ID, concat(TIPO_OBSERVACION , ": " , OBSE_NOTAS) AS NOTAS, OBSE_APROBADA AS APROBADO, OBSE_ADJUNTO AS ADJUNTO, concat("Proceso: ", CATE_NOMBRE) as CATEGORIA, "NOTA_DE_OBSERVACIONES" as TIPO, TIPO_OBSERVACION as SUB_TIPO, o.TIPO_ID AS ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from observacion o inner join tipo_observacion tpo on tpo.TIPO_ID = o.TIPO_ID inner join evaluacion e on e.EVAL_ID = o.EVAL_ID inner join categorizacion c on c.CATE_ID = e.CATE_ID inner join proyecto p on p.PROY_ID = e.PROY_ID where (OBSE_ACTIVO = 1 and o.ESTD_ID = 2)';
        $Documentos = 'select docu_migrado as migrado, PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR, PROY_ANIOIDENTIFICADOR, p.PROY_ID, e.EVAL_ID, d.created_at as FECHA, PROY_NOMBRE, d.DOCU_ID as ID, concat(TIPD_NOMBRE, ": ", DOCU_NOTA) AS NOTAS, DOCU_APROBADO AS APROBADO, DOCU_ADJUNTO as ADJUNTO, concat("Proceso: ", CATE_NOMBRE) AS CATEGORIA, "NOTA_DE_RESPUESTA" as TIPO, TIPD_TIPO AS SUB_TIPO, d.TIPD_ID as ID_SUB_TIPO, "" as ACTI_ID, "" as CATE_ID, "" as TIPD_NOMBRE, "" AS FECHA_ACTIVIDAD, "" as ACTI_NOMBRE, "" as DOCU_ID, "" as DOCU_DESCRIPCION, "" as DOCU_OBSERVACION, p.USUA_ID from documento d inner join tipo_documento td on td.TIPD_ID = d.TIPD_ID inner join evaluacion e on e.EVAL_ID = d.EVAL_ID inner join categorizacion c on c.CATE_ID = e.CATE_ID inner join proyecto p on p.PROY_ID = e.PROY_ID where (DOCU_ESTADO = 1 and d.ESTD_ID = 2 and td.TIPD_ID !=81 and td.TIPD_ID !=82)';
        $DocumentosVArios =


        $Page = ($Pagina -1) * 10;
        $NombreProy = '%' . $Palabra . '%';

        if($Palabra){
            return DB::select("select * from (($queryResolucion) union ($CorreFianza) union
            ($Fianzas) union ($Consultas) union ($Observaciones) union ($Documentos)) as Datos where (PROY_NOMBRE like ? or concat(PROY_INICIALIDENTIFICADOR, PROY_IDENTIFICADOR,'-',PROY_ANIOIDENTIFICADOR) = ?) order by FECHA asc limit $Page,10", [$NombreProy, $NombreProy]);
        }

        return DB::select("select * from (($queryResolucion) union ($CorreFianza) union
        ($Fianzas) union ($Consultas) union ($Observaciones) union ($Documentos)) as Datos order by FECHA asc limit $Page,10");
    }

    public function ModalDocsTitular($IdProyecto, $IdCate, $IdActividad, $Accion, $NItem, $Tipo, $Usuario, $IdDoc){
        $TipoDocs = self::GetListaTipoDocumentos($IdCate, $IdActividad, 'ENTRADA','MANUAL');

        $Mensajes = ['Rechazar', 'Aprobar'];
        $Colores = ['btn-danger','btn-green'];
        $Titulos = [
            'Si rechaza el documento, retornara el proyecto al punto de decisión anterior para poder tomar otra opción dentro del seguimiento de la evaluación del proyecto.',
            'Al aprobar el documento se le notificara al usuario Externo a través de un correo electrónico y la creación de una nota de comunicación dentro de la plataforma ambiental.'
        ];

        $Evaluaciones = DB::select('select e.PROY_ID, a.ACTI_ID, e.EVAL_ID, concat("Proceso: ", CATE_NOMBRE) as CATEGORIA, c.CATE_ID, p.USUA_ID from evaluacion e, categorizacion c, proyecto p, actividad a, usuario u where e.CATE_ID = c.CATE_ID and e.PROY_ID = '.$IdProyecto.' and e.ACTI_ID = a.ACTI_ID and u.USUA_ID = p.USUA_ID GROUP BY e.EVAL_ID ORDER BY e.EVAL_ID');

        return view('main.aviso_notificacion.modalDocTitular',['Evaluaciones' => $Evaluaciones, 'NItem' => $NItem,'Accion' => $Accion,'TipoDocs' =>$TipoDocs,'Tipo' => $Tipo, 'IdCate' => $IdCate,
        'BtnText' => $Mensajes[$Accion],'BtnColor' => $Colores[$Accion], 'Titulo' => $Titulos[$Accion], 'IdProyecto' => $IdProyecto, 'Usuario' => $Usuario]);
    }

    public function ProcesosporTipo($Id,$IdActividad){ //IdCategoria IdActividad
        if($Id == 3){
            if($Id == 16){
                return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $Id)->where('TIPD_TIPO','ENTRADA')->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', 'MANUAL')
                ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', 'ENTRADA')->where('TIPD_ACCION','MANUAL')->where('TIPD_ID','!=', 14)->orwhere('TIPD_ID',13)->get();
            }else{//IdCate 3
                return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $Id)->where('TIPD_TIPO','ENTRADA')->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', 'MANUAL')
                ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', 'ENTRADA')->where('TIPD_ACCION', 'MANUAL')->orwhere('TIPD_ID',13)->get();
            }
        }else{
            return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $Id)->where('TIPD_TIPO', 'ENTRADA')->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', 'MANUAL')
            ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', 'ENTRADA')->where('TIPD_ACCION', 'MANUAL')->where('ACTT_ID',0)
            ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', 'ENTRADA')->where('TIPD_ACCION', 'MANUAL')->where('ACTT_ID',$IdActividad)->get();
        }
    }

    public static function GetListaTipoDocumentos($IdCate, $IdActividad, $TipoDoc, $Accion){

        if($IdCate == 3){
            if($IdCate == 16){
                return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $IdCate)->where('TIPD_TIPO',$TipoDoc)->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', $Accion)
                ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', $TipoDoc)->where('TIPD_ACCION',$Accion)->where('TIPD_ID','!=', 14)->orwhere('TIPD_ID',13)
                ->select('TIPD_ID','TIPD_NOMBRE','TABLA_REFERENCIA','TIPD_TIPO','TIPD_ESTADO','CATE_ID')->orderBy('TIPD_NOMBRE')->get();
            }else{
                return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $IdCate)->where('TIPD_TIPO',$TipoDoc)->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', $Accion)
                ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', $TipoDoc)->where('TIPD_ACCION',$Accion)->orwhere('TIPD_ID',13)
                ->select('TIPD_ID','TIPD_NOMBRE','TABLA_REFERENCIA','TIPD_TIPO','TIPD_ESTADO','CATE_ID')->groupBy('TIPD_NOMBRE')->orderBy('TIPD_NOMBRE')->get();
            }

        }else{
            return TipoDocumento::where('TIPD_ESTADO', 1)->where('CATE_ID', $IdCate)->where('TIPD_TIPO',$TipoDoc)->where('ACTT_ID',$IdActividad)->where('TIPD_ACCION', $Accion)
            ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', $TipoDoc)->where('TIPD_ACCION',$Accion)->where('ACTT_ID',0)
            ->orwhere('TIPD_ESTADO', 1)->where('CATE_ID', 0)->where('TIPD_TIPO', $TipoDoc)->where('TIPD_ACCION',$Accion)->where('ACTT_ID',$IdActividad)
            ->select('TIPD_ID','TIPD_NOMBRE','TABLA_REFERENCIA','TIPD_TIPO','TIPD_ESTADO','CATE_ID')->orderBy('TIPD_NOMBRE')->get();
        }
    }

    public function buscador($Pagina = 1, $Busqueda = '')
    {
        $Notificaciones = $this->GetInfoData($Pagina, $Busqueda);
        $baseUrlD = Session::get('url_docs'). '/PROYECTOS';
        $Url = Session::get('url_docs');
        $baseUrl = $baseUrlD;

        return view('main.aviso_notificacion.viewlist1', compact('Pagina', 'Busqueda', 'baseUrl','baseUrlD', 'Notificaciones'));

    }

    public static function GetEmailByIdEntidad_SendTitular($IdProyecto){
        return Proyecto::where('PROY_ID',$IdProyecto)->where('TITDA_ID',1)->where('titular_datos.ESTADO',1)->join('titular','titular.TITU_ID','proyecto.TITU_ID')
        ->join('usuario', 'usuario.USUA_ID','titular.USUA_CREACION')->join('titular_datos','titular.TITU_ID','titular_datos.TITU_ID')
        ->select('TITD_CORREO','USUA_LOGIN')->first();
    }

    public function GuardarDocsTitular(Request $Data){
        $TipoDoc = TipoDocumento::where('TIPD_ESTADO',1)->where('TIPD_ID', $Data->Tipo)->first();

        $TablaReferencia =  $TipoDoc->TABLA_REFERENCIA;
        $ID_ACTIVIDAD_REF = $TipoDoc->ACTI_ID;

        $Documento = Documento::where('DOCU_ID', $Data->Referencia)->first();
        $Documento->DOCU_APROBADO = $Data->Accion;
        $Documento->TIPD_ID = $Data->Tipo;
        $Documento->DOCU_OBSERVACION = $Data->Notas;
        $Documento->DOCU_NOTA = $Data->Descripcion . '|' . $Data->Notas;
        $Documento->EVAL_ID = $Data->EVAL_ID;
        $Documento->DOCU_FECHAAPROB = date('Y-m-d H:i:s');
        $Documento->USUA_APROB = Session::get('id_usuario');
        $Documento->save();


        if($ID_ACTIVIDAD_REF != 0){
            $Fecha = date('Y-m-d H:i:s');
            $Historial = new HistorialActividad();

            $Historial->TECN_ID = Session::get('TECN_ID');
            $Historial->REFE_ID = $Data->Referencia;
            $Historial->HISA_COMENTARIOS = $Data->Notas;
            $Historial->HISA_ACTIVO = 1;
            $Historial->ACTI_ID = $ID_ACTIVIDAD_REF;
            $Historial->HISA_FECHAACTIVIDAD = $Fecha;

            $Historial->save();
            histoActividadController::ActividadEvaluacion($Data->IdEvaluacion, $ID_ACTIVIDAD_REF);
        }

        $TipoDoc = TipoDocumento::find($Documento->TIPD_ID);
        $this->EnviarMailDocTitular($Data->IdProyecto, $TipoDoc->TIPD_NOMBRE, $Documento->DOCU_ADJUNTO, $Data->Accion,
        $Documento->DOCU_OBSERVACION, $Documento->DOCU_DESCRIPCION, $Documento->DOCU_ID, $Documento->EVAL_ID,
         $Data->Mails, 1 );

    }

    public function ShowModal($IdProyecto, $Accion, $Usuario, $NItem){

        $Proyecto = self::GetEmailByIdEntidad_SendTitular($IdProyecto);
        $ventanilla = Parametro::find(22)->PARA_VALOR;

        if(empty($Proyecto->USUA_LOGIN)){
            $Email =  $Proyecto->TITD_CORREO . ";" . $ventanilla . ";". Session::get("correo_usuario");
            $NotaAviso = "Documento Avisado por medio de correo electrónico a: " . $Proyecto->TITD_CORREO . " con copia a: " .$ventanilla. " el día " . date('d-m-Y') . " a las " . date('h:i:s a');
        }elseif(empty($Proyecto->TITD_CORREO)){
            $Email = $Proyecto->USUA_LOGIN .';'. $ventanilla .";" . Session::get("correo_usuario");
            $NotaAviso = "Documento Avisado por medio de correo electrónico a: " . $Proyecto->USUA_LOGIN . " con copia a: " .$ventanilla. " el día " . date('d-m-Y') . " a las " . date('h:i:s a');
        }
        else{
            $Email = $Proyecto->USUA_LOGIN .';' . $Proyecto->TITD_CORREO . ";" . $ventanilla . ";" . Session::get("correo_usuario");
            $NotaAviso = "Documento Avisado por medio de correo electrónico a: " . $Proyecto->TITD_CORREO . " con copia a: " . $ventanilla ." el día " . date('d-m-Y') . " a las " . date('h:i:s a');
        }

        return view('main.aviso_notificacion.modalDoc',compact('Email','NotaAviso','Accion', 'NItem','IdProyecto', 'Usuario'));
    }

    public function GuardarProceso(Request $Data){
        //return DB::transaction(function() use ($Data){.

            $Fecha = date('Y-m-d H:i:s');
            $tipoDoc = 'docu';


                        if($Data->Tipo == 'NOTA_DE_RESPUESTA'){

                            $Documento = Documento::where('DOCU_ID', $Data->Referencia)->first();

                            // 1. Datos Generales
                            $FechaActual = date('Y-m-d H:i:s'); 
                            $FechaLegible = date('d/m/Y h:i A'); // Para los mensajes de texto
                            $idUsuarioActual = Session::get('id_usuario');

                            // 2. Construcción de Bitácora para el Documento
                            $UserObj = Usuario::where('USUA_ID', $idUsuarioActual)->select('USUA_LOGIN')->first();
                            $NombreUsuario = $UserObj ? $UserObj->USUA_LOGIN : 'Sistema';
                            $CorreosDestino = $Data->EmailAviso;

                            $LogAuditoria = " | [Avisado el: " . $FechaLegible . " por: " . $NombreUsuario . " a: " . $CorreosDestino . "]: " . $Data->NAviso;
                            $Documento->DOCU_NOTA .= $LogAuditoria;

                            // 3. Actualización de Campos de Control de Aviso en Documento
                            $Documento->DOCU_FECHA_AVISO = $FechaActual;
                            $Documento->DOCU_USUA_AVISO = $idUsuarioActual;
                            $Documento->ESTD_ID = 3; 

                            $Documento->save();

                            // =========================================================================
                            // LÓGICA ESPECIAL: NOTA DE CATEGORIZACION (ID 87)
                            // =========================================================================
                            if($Documento->TIPD_ID == 87){
        
                                $ID_ACTIVIDAD_DESTINO = 97;
                                $ID_ESTADO_PROYECTO = 8;

                                // A. Actualizar Tabla EVALUACION
                                $Evaluacion = Evaluacion::find($Documento->EVAL_ID);
                                if($Evaluacion){
                                    $Evaluacion->ACTI_ID = $ID_ACTIVIDAD_DESTINO; 
                                    $Evaluacion->EVAL_FECHAACTIVIDAD = $FechaActual; 
                                        $Evaluacion->save();
                                }

                                // B. Actualizar Tabla PROYECTO
                                $Proyecto = Proyecto::find($Data->IdProyecto);
                                if($Proyecto){
                                    $Proyecto->ACTI_ID = $ID_ACTIVIDAD_DESTINO; 
                                    $Proyecto->ESTP_ID = $ID_ESTADO_PROYECTO;  
                                    $Proyecto->PROY_FACTIVIDAD = $FechaActual; 
                                    $Proyecto->save();
                                }

                                // C. Guardar en HISTORIAL ACTIVIDAD
                                $Historial = new HistorialActividad();
                                // Obtenemos el ID Técnico de la sesión (asumiendo que está seteado como en el resto del controlador)
                                $Historial->TECN_ID = Session::get('TECN_ID'); 
                                $Historial->EVAL_ID = $Documento->EVAL_ID;
                                $Historial->REFE_ID = $Data->Referencia; // Referencia al ID del Documento
                                $Historial->ACTI_ID = $ID_ACTIVIDAD_DESTINO; // 97
        
                                // Mensaje personalizado solicitado
                                $Historial->HISA_COMENTARIOS = "Nota de categorización avisado en fecha " . $FechaLegible . " por el usuario " . $NombreUsuario;
        
                                $Historial->HISA_FECHAACTIVIDAD = $FechaActual;
                                $Historial->HISA_ACTIVO = 1;
                                $Historial->save();
                            }
                            // =========================================================================

                            // 4. Envío de Correo
                            $this->EnviarMail($Data->IdProyecto, $Data->Tipo, $Data->Url, $Data->Accion, $Documento->DOCU_NOTA, $Data->EmailAviso, $Data->Usuario, $Data->IdEvaluacion, $Documento->DOCU_ID, $tipoDoc);
    
                            return '00';
                        }




            $ACTI_ID = $ACTI_AVISO = $TIPD_ID = $Notas = 0;

            $estados = ['NOTA_CORRECCION_DE_FIANZA' => ['ACTI_ID' => 35, 'ACTI_AVISO' => 32, 'TIPD_ID' => 18, 'TipoDoc' => 'solfc'],
                        'NOTA_SOLICITUD_DE_FIANZA' => ['ACTI_ID' => 27, 'ACTI_AVISO' => 28, 'TIPD_ID' => 17, 'TipoDoc' => 'solf'],
                        'NOTA_DE_CONSULTA_PUBLICA' => ['ACTI_ID' => 22, 'ACTI_AVISO' => 23, 'TIPD_ID' => 26, 'TipoDoc' => 'conp'],
                        'NOTA_DE_OBSERVACIONES' => ['ACTI_ID' => 9, 'ACTI_AVISO' => 10, 'TIPD_ID' => 15, 'TipoDoc' => 'obse'],
                    ];

            if($Data->Tipo == "RESOLUCION_DEL_PROYECTO"){
                $TIPD_ID = 25;
                switch($Data->IdSubTipo){
                    case 1:
                        $ACTI_ID = 50;
                        $ACTI_AVISO = 51;
                        break;
                    case 17:
                        $ACTI_ID = 63;
                        $ACTI_AVISO = 64;
                        break;
                    default:
                        $ACTI_ID = 14;
                        $ACTI_AVISO = 15;
                        break;
                }
                $tipoDoc = 'eval';
            }else{
                $TIPD_ID = $estados[$Data->Tipo]['TIPD_ID'];
                $ACTI_ID = $estados[$Data->Tipo]['ACTI_ID'];
                $ACTI_AVISO = $estados[$Data->Tipo]['ACTI_AVISO'];
                $tipoDoc = $estados[$Data->Tipo]['TipoDoc'];
            }

            if($Data->SubTipo == ''){
                $Notas = $Data->NValidacion;
            }else{
                $Notas = $Data->SubTipo . ': ' . $Data->NValidacion;
            }

            $this->AprobarDocs($Data->Accion, $Data->Tipo, $Data->Referencia, $Notas);

            if($Data->Accion != 2){
                $Historial1 = new HistorialActividad();
                $Historial2 = new HistorialActividad();

                $Historial1->TECN_ID = $Historial2->TECN_ID = Session::get('TECN_ID');
                $Historial1->EVAL_ID = $Historial2->EVAL_ID = $Data->IdEvaluacion;
                $Historial1->REFE_ID = $Historial2->REFE_ID = $Data->Referencia;
                $Historial1->HISA_COMENTARIOS = $Historial2->HISA_COMENTARIOS = $Notas;
                $Historial1->HISA_ACTIVO = $Historial2->HISA_ACTIVO = 1;
                $Historial1->ACTI_ID = $ACTI_ID;
                $Historial2->ACTI_ID = $ACTI_AVISO;
                $Historial1->HISA_FECHAACTIVIDAD = $Fecha;
                $Historial2->HISA_FECHAACTIVIDAD = date('Y-m-d H:i:s',strtotime( '+1 minutes'));;

                $Historial1->save();
                $Historial2->save();

                histoActividadController::ActividadEvaluacion($Data->IdEvaluacion, $ACTI_AVISO);
            }

            if($Data->Accion == 1){
                $Documento = new Documento();
                $Documento->EVAL_ID = $Data->IdEvaluacion;
                $Documento->TIPD_ID = $TIPD_ID;
                $Documento->DOCU_NOTA = $Notas;
                $Documento->REFE_ID = $Data->Referencia;
                $Documento->DOCU_ADJUNTO = $Data->Adjunto;
                $Documento->DOCU_ESTADO = 1;
                $Documento->save();
            }

            if($Data->Tipo == 'RESOLUCION_DEL_PROYECTO' && $Data->Accion == 1 && $Data->IdSubTipo == 3){

                $Evaluacion = new Evaluacion();
                $Evaluacion->PROY_ID = $Data->IdProyecto;
                $Evaluacion->CATE_ID = 3;
                $Evaluacion->EVAL_FECHACATEGORIZACION = $Fecha;
                $Evaluacion->ACTI_ID = 14;
                $Evaluacion->EVAL_ACTIVO = 1;
                histoActividadController::SetGuardarEvaluacion($Evaluacion, $Data->IdEvaluacion);
            }

            $this->EnviarMail($Data->IdProyecto, $Data->Tipo, $Data->Url, $Data->Accion, $Notas, $Data->EmailAviso, $Data->Usuario, $Data->IdEvaluacion, $Data->Referencia, $tipoDoc );

            return '00';

        //});
    }

    public static function GetEmailOfTecnicoByProyecto($IdProyecto){
        try{

            $tecnicos = Usuario::where('TECN_ACTIVO', 1)->where('proyecto.PROY_ID', $IdProyecto)->where('tecnico_proyecto.TECP_ACTIVO', 1)->join('tecnico','tecnico.USUA_ID','usuario.USUA_ID')
            ->join('tecnico_proyecto','tecnico_proyecto.TECN_ID','tecnico.TECN_ID')->join('evaluacion','evaluacion.EVAL_ID','tecnico_proyecto.EVAL_ID')
            ->join('proyecto','proyecto.PROY_ID','evaluacion.PROY_ID')->select('USUA_LOGIN')->get();

            if( count($tecnicos) > 0 ){
                return array_column($tecnicos->toArray(), 'USUA_LOGIN');
            }

        }catch(Exception $Ex){ }

        return [];
    }

    private function EnviarMail($IdProyecto, $Tipo, $UrlDoc, $Respuesta, $Notas, $EmailParam, $Usuario, $IdEval, $IdDoc, $tipoDoc){


        $Template = $Asunto=$Url = $UrlControl = $PlataformaInterna = $PlataformaExterna = $NotaConfidencial = $TemplateHtml = '';

        try{

            $Info = histoActividadController::GetEmailByIdEntidad($IdProyecto);
            $InfoMails = self::GetEmailByIdEntidad_SendTitular($IdProyecto);

            switch($Respuesta){
                case 0:
                    $Template = histoActividadController::GetTemplateEmail(6);
                    break;
                case 1:
                    $Template = histoActividadController::GetTemplateEmail(5);
                    break;
                case 2:
                    $Template = histoActividadController::GetTemplateEmail(12);
                    break;
            }

            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;
            $Emails = array();

            switch($Respuesta){
                case 0:
                    $Emails = self::GetEmailOfTecnicoByProyecto($IdProyecto);
                    break;
                case 1:
                    $Emails = explode(';', $EmailParam);
                    $IdReceptor = $Info->USUA_ID;
                    break;
            }

           // $Emails[] = $InfoMails->USUA_LOGIN;
            //$Emails[] = $InfoMails->TITD_CORREO;

            $Url = $UrlDoc;
            $UrlReplace = str_replace('/','-', $Url);

            $UrlControl = route('descargar.descargarFile', [$IdEval, $UrlReplace, $IdDoc, str_replace(';', '-', $EmailParam), 0, $tipoDoc]);
            $PlataformaExterna = Parametro::find(8)->PARA_VALOR;
            $PlataformaInterna = Parametro::find(7)->PARA_VALOR;
            $NotaConfidencial = histoActividadController::GetTemplateEmail(2)->FORC_FORMATO;
            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#ANIO", "#PROYECTO", "#SECTOR", "#DESCRIPCION", "#TIPONOTA", "#URLDOCUMENTO", "#URLPLATAFORMA_AMBIENTAL_EXTERNA", "#URLPLATAFORMA_AMBIENTAL", "#OBS", "#USUARIO_SEA"],
            [$Info->PROY_IDENTIFICADOR, $Info->PROY_ANIOIDENTIFICADOR, $Info->PROY_NOMBRE, $Info->SECT_NOMBRE, $Info->PROY_DESCRIPCION, $Tipo, $UrlControl, $PlataformaExterna, $PlataformaInterna, $Notas, Session::get('correo_usuario')], $TemplateCuerpo);

            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $NotaConfidencial], $TemplateHtml);

            if(count($Emails) > 0){
                EnviarCorreo($Emails, $Asunto, $TemplateHtml);
            }

        }catch(Exception $ex){ }

        if($Respuesta == 1){
            histoActividadController::GuardarMensaje($TemplateHtml, $Asunto, $Usuario, $IdProyecto);
        }
    }

    private function EnviarMailDocTitular($IdProyecto, $TipoDoc, $UrlDoc, $Respuesta, $Notas, $FileName, $IdDoc, $IdEval, $correos, $SinConfirmacion = 0){

        try{
            $TemplateCuerpo = $TemplateHtml = $Template = $Asunto = $UrlExterno = $UrlInterno = $Url = '';
            $Emails = $EmailsObs = array();
            $Info = histoActividadController::GetEmailByIdEntidad($IdProyecto);
            $InfoMails = self::GetEmailByIdEntidad_SendTitular($IdProyecto);

            $Emails = explode(';', $correos);
            $Emails[] = "ventanilla@ambiente.gob.sv";

            if($Respuesta == 1){
                $Emails =  array_merge($Emails, self::GetEmailOfTecnicoByProyecto($IdProyecto));

                $EmailsObs[] = $InfoMails->USUA_LOGIN;
                $EmailsObs[] = $InfoMails->TITD_CORREO;

                $Template = histoActividadController::GetTemplateEmail(22);
            }else{

                $Emails[] = $InfoMails->USUA_LOGIN;
                $Emails[] = $InfoMails->TITD_CORREO;
                $Template = histoActividadController::GetTemplateEmail(23);
            }

            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            $PlataformaExterna = Parametro::find(8)->PARA_VALOR;
            $PlataformaInterna = Parametro::find(7)->PARA_VALOR;

            $Url = $UrlDoc;
            $UrlReplace = str_replace('/','-', $Url);

            $UrlDoc = route('descargar.descargarFile', [$IdEval, $UrlReplace, $IdDoc, str_replace(';', '-', $correos), $SinConfirmacion]);

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#ANIO", "#PROYECTO", "#SECTOR", "#DESCRIPCION", "#TIPONOTA", "#URLDOCUMENTO", "#URLPLATAFORMA_AMBIENTAL_EXTERNA", "#URLPLATAFORMA_AMBIENTAL", "#Motivo", "#DOCUMENTO_ADJUNTO","#INICIALIDENTIFICADOR"],
            [$Info->PROY_IDENTIFICADOR, $Info->PROY_ANIOIDENTIFICADOR, $Info->PROY_NOMBRE, $Info->SECT_NOMBRE, $Info->PROY_DESCRIPCION, $TipoDoc, $UrlDoc, $PlataformaExterna, $PlataformaInterna,$Notas, $FileName,$Info->PROY_INICIALIDENTIFICADOR], $TemplateCuerpo);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;

            $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO] , $TemplateHtml);

            EnviarCorreo($Emails, $Asunto, $TemplateHtml);
            EnviarCorreo($EmailsObs, $Asunto, $TemplateHtml);

        }catch(Exception $ex){  }

        if($Respuesta == 1){
            histoActividadController::GuardarMensaje($TemplateHtml, $Asunto, $Info->USUA_CREACION, $IdProyecto);
        }
    }

    private function AprobarDocs($Accion, $Tipo, $Referencia, $Notas){
        $Response = [0,1,0];
        $Estados = [4,3,1];
        $Elaborado = [null, null, 0];
        $Aprovacion = $Response[$Accion];
        $Fecha = date('Y-m-d H:i:s');
        $Info = null;

        switch($Tipo){
            case 'NOTA_DE_OBSERVACIONES':
                $Info = Observacion::where('OBSE_ID',$Referencia)->first();

                if($Accion != 2){
                    $Info->OBSE_APROBADA = $Aprovacion;
                    $Info->OBSE_FAPROBACION = $Fecha;
                }
                $Info->ESTD_ID = $Estados[$Accion];
                $Info->OBSE_ELABORADO = $Elaborado[$Accion];
                $Info->OBSE_FESTADO = $Fecha;

                break;
            case 'NOTA_DE_CONSULTA_PUBLICA':
                $Info = ConsultaPublica::where('CONP_ID', $Referencia)->first();
                if($Accion != 2){
                    $Info->CONP_APROBADA = $Aprovacion;
                    $Info->CONP_FAPROBADA = $Fecha;
                }
                $Info->CONP_ELABORADO = $Elaborado[$Accion];
                $Info->ESTD_ID = $Estados[$Accion];
                $Info->CONP_FESTADODOC = $Fecha;
                break;
            case 'NOTA_SOLICITUD_DE_FIANZA':
            case 'NOTA_CORRECCION_DE_FIANZA':
                $Info = SolicitudFianza::where('SOLF_ID', $Referencia)->first();
                if($Accion != 2){
                    $Info->SOLF_APROBADA = $Aprovacion;
                    $Info->SOLF_FAPROBADA = $Fecha;
                }

                if($Tipo == 'NOTA_SOLICITUD_DE_FIANZA'){
                    $Info->ESTD_ID = $Estados[$Accion];
                }else{
                    $OtrosEst = [1,3,1];
                    $Info->ESTD_ID = $OtrosEst[$Accion];
                }

                $Info->SOLF_ELABORADO = $Elaborado[$Accion];
                $Info->SOLF_FESTADODOC = $Fecha;
                break;
            case 'RESOLUCION_DEL_PROYECTO':
                $Info = Evaluacion::where('EVAL_ID', $Referencia)->first();
                if($Accion != 2){
                    $Info->EVAL_RESPUESTAAPROBACION = $Aprovacion;
                    $Info->EVAL_FECHAAPROBACION = $Fecha;
                }
                $Info->EVAL_ELABORADO = $Elaborado[$Accion];
                $Info->ESTD_ID = $Estados[$Accion];
                $Info->EVAL_FECHAESTADODOCUMENTO = $Fecha;
                break;
            default: return;
        }

        $Info->save();

    }
}
