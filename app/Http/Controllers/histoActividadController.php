<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\ConsultaPublica;
use App\Models\Proyecto;
use App\Models\HistorialActividad;
use App\Models\Evaluacion;
use App\Models\FormatoCorreo;
use App\Models\Mensaje;
use App\Models\ModificacionEvaluacion;
use App\Models\Observacion;
use App\Models\Parametro;
use App\Models\SolicitudFianza;
use App\Models\Tecnicos;
use App\Models\TipoModificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\TipoAuditoria;
use App\Models\TipoRequerimiento;
use Exception;
use Illuminate\Contracts\Session\Session as SessionSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class histoActividadController extends Controller {

    public function GetAccion($IdProyecto = '', $Accion = 1){

        $Proyecto = Proyecto::where('PROY_ID', $IdProyecto)->join('titular','proyecto.TITU_ID','titular.TITU_ID')
                ->select('PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','PROY_NOMBRE','TITU_NOMBRE','proyecto.CATE_ID','PROY_FCREACION', 'PROY_ID')->first();

        $Evaluacion = Evaluacion::where('PROY_ID', $IdProyecto)->where('EVAL_ACTIVO', 1)->first();
        Session::put('IdEvaluacion', $Evaluacion->EVAL_ID);
        Session::put('IdProyecto', $Evaluacion->PROY_ID);

        $Data = array('Proyecto' => $Proyecto, 'Accion' => $Accion, 'btnColor' => 'colorSea', 'btnText' => 'Confirmar', 'showAccept' => false);
        switch($Accion){
            case 1:
                $Data['Actividad'] = 43;
                $Data['btnColor'] = 'btn-danger';
                $Data['btnText'] = 'Anular proyecto';
                $Data['Titulo'] = 'ACEPTAR O ANULAR PROYECTO';
                $Data['showAccept'] = true;
                break;
            case 2:
                $Data['Actividad'] = 42;
                $Data['Titulo'] = 'ABANDONO DE TRAMITE';
                break;
            case 3:
                $Data['Actividad'] = 44;
                $Data['Titulo'] = 'Modificación de resolución Ambiental';
                $Data['PanelModifica'] = true;
                $Data['TiposModi'] = TipoModificacion::where('TIPM_ACTIVO',1)->get();
                $Data['Modificaciones'] = ModificacionEvaluacion::where('MODE_ESTADO' , 1)->where('EVAL_ID', $Evaluacion->EVAL_ID)
                ->join('tipo_modificacion', 'tipo_modificacion.TIPM_ID','modificacion_evaluacion.MODE_TIPO')->select('MODE_ID','TIPM_TIPO')->get();
                break;
            case 4:
                $Data['Actividad'] = 47;
                $Data['Titulo'] = 'Recurso de revisión';
                break;
            case 5:
                $Data['Actividad'] = 67;
                $Data['Titulo'] = 'Nueva Auditoría ambiental';
                $Data['divauditoria'] = true;
                $Data['Auditorias'] = TipoAuditoria::all();
                $Data['Requerimientos'] = TipoRequerimiento::all();
                break;
            default:
                return '';
        }
        return view('main.proyectos.cambiar_accion', $Data);
    }

    public function AddModificacion(Request $Data){
        $info = new ModificacionEvaluacion();

        $info->EVAL_ID = Session::get('IdEvaluacion');
        $info->MODE_TIPO = $Data->ModiItem;
        $info->MODE_ESTADO = 1;
        $info->save();

        $Modificacion = ModificacionEvaluacion::where('MODE_ESTADO' , 1)->where('MODE_ID', $info->MODE_ID)
            ->join('tipo_modificacion', 'tipo_modificacion.TIPM_ID','modificacion_evaluacion.MODE_TIPO')->select('MODE_ID','TIPM_TIPO')->first();
        return view('main.proyectos.rowModificacion',compact('Modificacion'));
    }

    public function DeleteModificacion(ModificacionEvaluacion $Item){
        $Item->MODE_ESTADO = 0;
        $Item->save();
        return '';
    }

    public function SaveActionProyect(Request $Data) {


        $Fecha = date('Y-m-d H:i:s');
        $IdOldEvaluacion = Session::get('IdEvaluacion');
        $NuevaEvaluacion = new Evaluacion();

        $NuevaEvaluacion->PROY_ID = $Data->IdProyecto;
        $NuevaEvaluacion->EVAL_FECHACATEGORIZACION = $Fecha;
        $NuevaEvaluacion->ACTI_ID = $Data->Actividad;
        $NuevaEvaluacion->EVAL_ACTIVO = 1;
        $NuevaEvaluacion->EVAL_IDEVALUACIONASOCIADA = $IdOldEvaluacion;
        $NuevaEvaluacion->EVAL_ESRECURSOREVISION = 0;
        $NuevaEvaluacion->EVAL_ESMODIFICACION = 0;

        switch($Data->Actividad){
            case 1:
                if($Data->Accion != 8){
                    $this->SendMailAccion(Session::get('IdProyecto'), 18, $Data->Comentario);
                }
                $Data->Accion = 8;
                break;
            case 44:
                $NuevaEvaluacion->CATE_ID = 5;
                $NuevaEvaluacion->EVAL_ESMODIFICACION = 1;
                $IdEvaluacion =  self::SetGuardarEvaluacion($NuevaEvaluacion, $IdOldEvaluacion);
                break;
            case 47:
                $NuevaEvaluacion->CATE_ID = 6;
                $NuevaEvaluacion->EVAL_ESRECURSOREVISION = 1;
                $IdEvaluacion =  self::SetGuardarEvaluacion($NuevaEvaluacion, $IdOldEvaluacion);
                break;
            case 67:
                $NuevaEvaluacion->CATE_ID = 8;
                $NuevaEvaluacion->EVAL_ESAUDITORIA = 1;
                $NuevaEvaluacion->EVAL_FECHAPROGRAMAUDIT = $Data->FechaAuditoria;
                $NuevaEvaluacion->TIPA_ID = $Data->TipoAuditoria;
                $NuevaEvaluacion->TIRE_ID = $Data->RequireTipo;

                switch($Data->SelectBox) {
                    case 1:
                        $IdEvaluacion =  self::SetGuardarEvaluacion($NuevaEvaluacion, $IdOldEvaluacion);
                        $Data->Comentario = $Data->Comentario . '|Fecha de programación de visita: ' . $Data->FechaAuditoria;
                        break;
                    case 2:
                        $Data->Comentario = $Data->Comentario . '|Fecha de reprogramación de visita: ' . $Data->FechaAuditoria;
                        $Data->Actividad = 85;
                        $UpdateEvaluacion = Evaluacion::where('EVAL_ID', $IdOldEvaluacion)->first();
                        if($UpdateEvaluacion->EVAL_NUMEROREPROGRAMAUDIT == null){
                            $UpdateEvaluacion->EVAL_NUMEROREPROGRAMAUDIT = 0;
                        }
                        $UpdateEvaluacion->EVAL_NUMEROREPROGRAMAUDIT++;
                        $UpdateEvaluacion->save();

                        break;
                }
                break;
        }

        $Tecnico = Session::get('TECN_ID');

        if ($Data->Actividad==42) {

            self::ActividadEvaluacion($IdOldEvaluacion, $Data->Actividad);
            self::RegistroActividad($Tecnico, $Data->Actividad, $IdOldEvaluacion, $Data->Comentario, $Fecha);

        } elseif($Data->Actividad == 43) {

            self::ActividadEvaluacion($IdOldEvaluacion, $Data->Actividad);
            self::RegistroActividad($Tecnico, $Data->Actividad, $IdOldEvaluacion, $Data->Comentario, $Fecha);

        } elseif($Data->Actividad ==1) {

            self::ActividadEvaluacion($IdOldEvaluacion, $Data->Actividad);
            self::RegistroActividad($Tecnico, $Data->Actividad, $IdOldEvaluacion, $Data->Comentario, $Fecha);

        } elseif($Data->Actividad == 85) {

            self::ActividadEvaluacion($IdOldEvaluacion, $Data->Actividad);
            self::RegistroActividad($Tecnico, $Data->Actividad, $IdOldEvaluacion, $Data->Comentario, $Fecha);

        } else {

            self::ActividadEvaluacion($IdEvaluacion, $Data->Actividad);
            self::RegistroActividad($Tecnico, $Data->Actividad, $IdEvaluacion, $Data->Comentario, $Fecha);
        }


        if($Data->Actividad != 44 && $Data->Actividad != 47 && $Data->Actividad != 42 && $Data->Accion != 5 && $Data->Accion != 8 && $Data->Actividad != 67){
            $IdMail = 13;
            if($Data->Accion == 1){ $IdMail = 14; }
            $this->SendMailAccion(Session::get('IdProyecto'), $IdMail, $Data->Comentario);
        }

        if($Data->Actividad == 42){
            $IdMail = 14;
            $this->SendMailAccion(Session::get('IdProyecto'), $IdMail, $Data->Comentario);

        }
        return route('proyectos.detalle',[$Data->IdProyecto]);
    }

    private function SendMailAccion($IdProyecto, $IdMail, $Comentario){
        $Template = $Asunto = '';
        try{

            $Formato = self::GetTemplateEmail($IdMail);
            $Asunto = $Formato->FORC_ASUNTO;
            $InfoUser = self::GetEmailByIdEntidad($IdProyecto);

            $UrlExterno = Parametro::find(8);
            $UrlPAmbiental = Parametro::find(7);
            $NotaConfidencial = self::GetTemplateEmail(2);

            $Template = str_replace( ['#IDENTIFICADOR','#ANIO', '#PROYECTO','#SECTOR','#DESCRIPCION','#URLPLATAFORMA_AMBIENTAL_EXTERNA','#URLPLATAFORMA_AMBIENTAL','#Motivo', '#INICIALIDENTIFICADOR']
                                    ,[$InfoUser->PROY_IDENTIFICADOR ,$InfoUser->PROY_ANIOIDENTIFICADOR, $InfoUser->PROY_NOMBRE, $InfoUser->SECT_NOMBRE, $InfoUser->PROY_DESCRIPCION,
                                    $UrlExterno->PARA_VALOR, $UrlPAmbiental->PARA_VALOR, $Comentario, $InfoUser->PROY_INICIALIDENTIFICADOR ],$Formato->FORC_FORMATO);

            $Formato = self::GetTemplateEmail(3);
            $correos = [$InfoUser->TITD_CORREO, $InfoUser->USUA_LOGIN];
            $correoTec = [Session::get('correo_usuario')];
            $TemplateHtml = str_replace(['#CUERPO_EMAIL','#NOTA_CONFIDENCIAL'],[$Template, $NotaConfidencial->FORC_FORMATO], $Formato->FORC_FORMATO);
            EnviarCorreo($correos, $Asunto, $TemplateHtml);
            EnviarCorreo($correoTec, $Asunto, $TemplateHtml);

        }catch(Exception $ex){ }

        histoActividadController::GuardarMensaje($Template, $Asunto, $InfoUser->USUA_CREACION);
    }

    public static function GetTemplateEmail($IdFormato){
        return FormatoCorreo::where('FORC_ACTIVO',1)->where('FORC_ID', $IdFormato)->select('*')->first();
    }

    public function EliminarHistorial(Request $request){
        $Historial = HistorialActividad::where('HISA_ID',$request->IdHistorial)->first();
        $Historial->HISA_ACTIVO = 0;
        $Historial->save();
        Log::info($request);
        //$Info = HistorialActividad::where('EVAL_ID', $request->IdEval)->where('HISA_ACTIVO', 1)->select('ACTI_ID')->orderBy('HISA_ID', 'desc')->first();
       // Log::info($Info);
       // Log::info($Info->ACTI_ID);
       // Log::info($request->IdEval);
       // self::ActividadEvaluacion($request->IdEval, $Historial->ACTI_ID);
    }

    public static function GetEmailByIdEntidad($IdProyecto){
        return Proyecto::where('PROY_ID', $IdProyecto)->where('TITDA_ID',1)->join('titular', 'titular.TITU_ID', 'proyecto.TITU_ID')
        ->join('titular_datos', 'titular_datos.TITU_ID','titular.TITU_ID')->join('usuario', 'usuario.USUA_ID','titular.USUA_CREACION')
        ->join('sector', 'sector.SECT_ID','proyecto.SECT_ID')
        ->select('USUA_CREACION','USUA_LOGIN','TITD_CORREO','PROY_NOMBRE','SECT_NOMBRE','PROY_DESCRIPCION','PROY_IDENTIFICADOR','PROY_INICIALIDENTIFICADOR','PROY_ANIOIDENTIFICADOR','titular.TITU_ITEM_VUC')->first();
    }

    public static function GuardarMensaje($Template, $Asunto, $Usuario, $IdProyecto = 0){
        $Message = new Mensaje();
        $Message->OBJE_ID = Session::get('IdProyecto', $IdProyecto);
        $Message->MENS_ASUNTO = $Asunto;
        $Message->MENR_ID = 3;
        $Message->MENS_ACTIVO = 1;
        $Message->MENS_FECHA = date('Y-m-d H:i:s');
        $Message->MENS_DESCRIPCION = $Template;
        $Message->USUA_IDEMISOR = $Message->USUA_IDCREACION = Session::get('id_usuario');
        $Message->USUA_IDRECEPTOR = $Usuario;
        $Message->save();
    }

    public static function SetGuardarEvaluacion($Evaluacion, $IdOldEvaluacion){


        $OldEvaluacion = Evaluacion::where('EVAL_ID',$IdOldEvaluacion)->first();
        $OldEvaluacion->EVAL_ACTIVO = 0;
        $OldEvaluacion->save();



        $Proyecto = Proyecto::where('PROY_ID', $OldEvaluacion->PROY_ID)->first();
        $Proyecto->CATE_ID = $Evaluacion->CATE_ID;
       // $Proyecto->ACTI_ID = $Evaluacion->ACTI_ID;
        $Proyecto->save();
        $Evaluacion->save();


        return $Evaluacion->EVAL_ID;
    }


    public static function ActividadEvaluacion($IdEvaluacion, $ActividadAviso){
        Log::info($IdEvaluacion);
        Log::info($ActividadAviso);
        $Evaluacion = Evaluacion::where('EVAL_ID',$IdEvaluacion)->first();
        $Proyecto = Proyecto::where('PROY_ID',$Evaluacion->PROY_ID)->first();


        $Evaluacion->ACTI_ID = $ActividadAviso;
        $Proyecto->ACTI_ID = $ActividadAviso;
        $Evaluacion->EVAL_FECHAACTIVIDAD = date('Y-m-d H:i:s');
        $Proyecto->PROY_FACTIVIDAD = date('Y-m-d H:i:s');



        if($ActividadAviso == 88){
            $Evaluacion->CATE_ID = $Proyecto->CATE_ID = 7;
            $Evaluacion->ACTI_ID = $Proyecto->ACTI_ID = 4;
        }



        $Evaluacion->EVAL_FECHAACTIVIDAD = date('Y-m-d H:i:s');
        $Proyecto->PROY_FACTIVIDAD = date('Y-m-d H:i:s');

        Log::info($Evaluacion->EVAL_FECHAACTIVIDAD);
        Log::info($Evaluacion->EVAL_FECHAACTIVIDAD);

        $Evaluacion->save();
        $Proyecto->save();


    }

    public function GuardarActividad(Request $request){
        $IdEval = Session::get('EvalActual')->EVAL_ID;
        //$IdEval = $request->EVAL_ID;

        if($request->Actividad != 58){
            self::ActividadEvaluacion($IdEval, $request->Actividad);
        }
        $IdReferencia = 0;
        $InfoActividad = Actividad::find($request->Actividad);

        switch($InfoActividad->TAB_PARAMETRO){
            case 'OBS_LEGAL':
            case 'OBS_TEC':
                $ObseActiva = 0;
                $NewObse = new Observacion();

                $Observacion = Observacion::where('EVAL_ID', $IdEval)->where('OBSE_ACTIVO', 1)->where('ESTD_ID', 1)->orderBy('OBSE_FCREACION', 'desc')->select('OBSE_ID','OBSE_FCREACION')->get();
                if(isset($Observacion[0])){
                    $ObseActiva = $Observacion[0]->OBSE_ID;
                }


                $NewObse->EVAL_ID = $IdEval;
                $NewObse->OBSE_NOTAS = $request->Comentario;

                if($ObseActiva > 0){

                    try{
                        $Observacion[0]->EVAL_ID = $IdEval;
                        $Observacion[0]->OBSE_NOTAS = $request->Comentario;

                        if($InfoActividad->TAB_PARAMETRO == 'OBS_LEGAL'){
                            $Observacion[0]->OBSE_LEGALES = 1;
                        }else{
                            $Observacion[0]->OBSE_TECNICAS = 1;
                        }
                        $Observacion[0]->OBSE_NOTAS .= " / " . $request->Comentario;
                        $Observacion[0]->save();
                    }catch(Exception $ex){ }

                }else{

                    if($InfoActividad->TAB_PARAMETRO == 'OBS_LEGAL'){
                        $NewObse->OBSE_LEGALES = 1;
                        $NewObse->OBSE_TECNICAS = 0;
                    }else{
                        $NewObse->OBSE_LEGALES = 0;
                        $NewObse->OBSE_TECNICAS = 1;
                    }

                    $NewObse->OBSE_ACTIVO = $NewObse->ESTD_ID = $NewObse->TIPO_ID = 1;
                    $NewObse->OBSE_FCREACION = $NewObse->OBSE_FESTADO = date('Y-m-d H:i:s');
                    $NewObse->TECN_ID = Session::get('TECN_ID');
                    $NewObse->save();
                }
                break;
            case 'NOTA_N1':
            case 'RESOLUCION':
                $IdReferencia = $IdEval;
                $this->CambiarEvaluacion($IdEval);
                $privilegios = Session::get('privilegios');
                $privilegios[] = 22;
                Session::put('privilegios', $privilegios);
                break;
            case 'CPUB':
                $Consulta = new ConsultaPublica();
                $Consulta->EVAL_ID = $IdEval;
                $Consulta->CONP_NOTAS = $request->Comentario;
                $Consulta->CONP_FCREACION = $Consulta->CONP_FESTADODOC = date('Y-m-d H:i:s');
                $Consulta->CONP_ACTIVO = $Consulta->ESTD_ID = 1;
                $Consulta->save();
                $IdReferencia = $Consulta->CONP_ID;
                break;
            case 'FIANZA':
                $Fianza = new SolicitudFianza();
                $Fianza->EVAL_ID = $IdEval;
                $Fianza->SOLF_NOTAS = $request->Comentario;
                $Fianza->SOLF_ACTIVO = $Fianza->ESTD_ID = 1;
                $Fianza->SOLF_FCREACION = $Fianza->CESTADODOC_FECHA = date('Y-m-d H:i:s');
                $Fianza->save();
                $IdReferencia = $Fianza->SOLF_ID;
                break;
        }

        self::RegistroActividad(Session::get('TECN_ID'), $request->Actividad, $IdEval, $request->Comentario, date('Y-m-d H:i:s'), $IdReferencia);

        //$this->SendMailCategoriaN3(Session::get('EvalActual')->PROY_ID, $request->Comentario);
        switch($request->Actividad){
            case 18:
                $this->SendMailConsultaPublica(Session::get('EvalActual')->PROY_ID);
                break;
            case 87:
                $this->SendMailCategoriaN3(Session::get('EvalActual')->PROY_ID, $request->Comentario);
                break;
        }
    }

    private function SendMailCategoriaN3($IdProy, $Notas) {
        try{

            $Template = self::GetTemplateEmail(33);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            $info = histoActividadController::GetEmailByIdEntidad($IdProy);
            if (is_null($info->TITU_ITEM_VUC) ){
                $Emails[] = $info->USUA_LOGIN;
            }else{
                $Emails[] = 'noreply@ambiente.gob.sv';
           }

            $emailsTec[] = Session::get("correo_usuario");
            $PAmbiental = Parametro::find(7)->PARA_VALOR;

            $tabla = DB::select("SELECT GROUP_CONCAT( concat('<tr>', '<td>', p.PREG_NOMBRE, '</td>', '<td>', if(p.SECF_ID = 4, if(pdc.PRDC_VALOR = 0, 'No', 'Si'), pdc.PRDC_VALOR), '</td>','<td>',pdc.PRDC_PONDERACION,'</td>' ,'</tr>'))
            AS Result from proyecto_detalle_categorizacion pdc inner join pregunta p on p.PREG_ID = pdc.PREG_ID LEFT JOIN categorizacion c on c.CATE_ID = pdc.CATE_ID where pdc.CATE_ID = 3 AND PROY_ID = ?", [$IdProy]);

            $infoTabla = view('main.aviso_notificacion.aviso-categorizacion', compact('tabla'));

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#PROYECTO", "#SECTOR", "#DESCRIPCION",  "#ANIO", '#URLPLATAFORMA_AMBIENTAL', '#COMENTARIOS', '#TABLA'],
            [$info->PROY_IDENTIFICADOR, $info->PROY_NOMBRE, $info->SECT_NOMBRE, $info->PROY_DESCRIPCION, $info->PROY_ANIOIDENTIFICADOR, $PAmbiental, $Notas, (isset($tabla[0]) ? $infoTabla : '')],$TemplateCuerpo);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);
            EnviarCorreo($Emails, $Asunto, $TemplateHtml);
            EnviarCorreo($emailsTec, $Asunto, $TemplateHtml);
        }catch(Exception $ex){ }
    }

    private function SendMailConsultaPublica($IdProy) {
        try{

            $Template = self::GetTemplateEmail(15);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;

            $info = histoActividadController::GetEmailByIdEntidad($IdProy);
            $Emails[] = Parametro::find(10)->PARA_VALOR;

            $PAmbiental = Parametro::find(7)->PARA_VALOR;

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#PROYECTO", "#SECTOR", "#DESCRIPCION",  "#ANIO", '#URLPLATAFORMA_AMBIENTAL'],
            [$info->PROY_IDENTIFICADOR, $info->PROY_NOMBRE, $info->SECT_NOMBRE, $info->PROY_DESCRIPCION, $info->PROY_ANIOIDENTIFICADOR, $PAmbiental],$TemplateCuerpo);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);

            EnviarCorreo($Emails, $Asunto, $TemplateHtml);
        }catch(Exception $ex){ }
    }

    private function CambiarEvaluacion($IdEvaluacion) {
        $Eval = Evaluacion::find($IdEvaluacion);
        $Eval->EVAL_ELABORADO = 0;
        $Eval->EVAL_FECHAELABORADO = null;
        $Eval->ESTD_ID = 1;
        $Eval->save();
    }

    public static function RegistroActividad($IdTecnico, $Actividad, $Evaluacion, $Comentario, $Fecha, $Referencia = 0, $Estado = 1) {

        $Historial = new HistorialActividad();
        $Historial->TECN_ID = $IdTecnico;
        $Historial->ACTI_ID = $Actividad;
        $Historial->EVAL_ID = $Evaluacion;
        $Historial->REFE_ID = $Referencia;
        $Historial->HISA_COMENTARIOS = $Comentario;
        $Historial->HISA_FECHAACTIVIDAD = $Fecha;
        $Historial->HISA_ACTIVO = 1;
        $Historial->save();
    }
}
