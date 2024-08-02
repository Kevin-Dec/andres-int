<?php

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailMailable;
use App\Models\NotificacionEmail;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

if(!function_exists('isAdmin')){
    function isAdmin($url){
        //return in_array($url, Session::get('urls'));
        return Session::get('perfil_usuario') == 'Administrador';
    }
}

if(!function_exists('DocMigrado')){
    function DocMigrado($url, $migrado, $carpeta = 'PROYECTOS', $urlSesion = 'url_docs',$vuc=null){
        if ($vuc==null){
            return ($migrado ? Session::get($urlSesion) . $url : Storage::disk('s3')->temporaryUrl( "$carpeta$url", '+20 minutes'));
        }else{
            $archivo = explode("/",$url);
            return "https://dtc.ventanilla.simple.sv/uploads/documentos/".$archivo[1];
        }

    }
}

if(!function_exists('GetNotifications')){
    function GetNotifications(){
        return DB::table('NOTIFICACION_EMAIL')->where('visto')
        ->where('id_usuario_destino', Session::get('id_usuario'))->count();
    }
}

if(!function_exists('VerDocumento')){
    function VerDocumento($url, $migrado, $evaluacion, $tipo, $urlFull = 1){
        return route('ver-documento', [$evaluacion, isset($migrado) ? $migrado : 0, str_replace('/', '-', $url), $tipo, $urlFull]);
    }
}

if(!function_exists('SaveDoc')){
    function SaveDoc($Documento, $IdProyecto, $Carpeta){

        $extension = $Documento->extension();
        $carpeta = '/PROYECTOS/' . $IdProyecto . '/' . $Carpeta;
        $url = Storage::disk('s3')->put($carpeta, $Documento, ['extension' => ".$extension"]);

        return  str_replace('PROYECTOS', '',  $url);
    }
}

if(!function_exists('EnviarCorreo')){

    function EnviarCorreo($Correos, $Asunto, $info, $notify = true){
        try{

            if(is_array($Correos)){
                for($i = 0; $i < count($Correos); $i++){
                    if($Correos[$i] == '' && str_contains($Correos[$i], '@') ){
                        unset($Correos[$i]);
                    }else{
                        $Correos[$i] = str_replace(' ', '', $Correos[$i]);
                    }
                }
            }else if($Correos == ''){
                return;
            }else{
                $mails[] = $Correos;
                $Correos = $mails;
            }

            if($notify){

                $notificaciones = [];
                $fecha = date('Y-m-d H:i:s');
                $usuarios = Usuario::whereIn('usua_login', $Correos)->get(['USUA_ID', 'USUA_LOGIN']);

                foreach($usuarios as $item){
                    $notificaciones[] = ['DESTINATARIO' => $item->USUA_LOGIN, 'ASUNTO' => $Asunto,
                     'CUERPO_CORREO' => $info, 'FECHA_INSERT' => $fecha, 'ID_USUARIO_DESTINO' => $item->USUA_ID];;
                }

                NotificacionEmail::insert($notificaciones);
            }

            $mail = new SendMailMailable($Asunto, $info);
            Mail::to($Correos)->send($mail);
        }catch(Exception $ex){  }
    }
}

