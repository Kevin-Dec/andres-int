<?php

use Illuminate\Support\Facades\Session;
use Google\Cloud\Storage\StorageClient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMailMailable;
use App\Models\NotificacionEmail;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

if(!function_exists('isAdmin')){
    function isAdmin($url){
        //return in_array($url, Session::get('urls'));
        return Session::get('perfil_usuario') == 'Administrador';
    }
}

if(!function_exists('DocMigrado')) {
    function DocMigrado($url, $migrado, $carpeta = 'PROYECTOS', $urlSesion = 'url_docs',$vuc=null) {
        Log::info($url);
        if ($vuc==null){
            return ($migrado ? Session::get($urlSesion) . $url : obtenerDocumentoBucketGoogle($carpeta.$url) /*Storage::disk('google')->temporaryUrl( "$carpeta$url", '+20 minutes')*/);
        }else{
            $archivo = explode("/",$url);
            return "https://dtc.ventanilla.simple.sv/uploads/documentos/".$archivo[1];
        }

    }
}

//RUTINA DEDICADA, CONSULTA BUCKET GOOGLE

    function obtenerDocumentoBucketGoogle($objectName) {

        $storage = new StorageClient([
            'keyFilePath' => config('services.google_cloud.key_file'),
        ]);

        $bucket = $storage->bucket('documentosea2');
        $object = $bucket->object($objectName);

        $urlFirmada = $object->signedUrl(
            new \DateTime('15 minutes'),
            [
                'method' => 'GET',
                'version' => 'v4'
            ]
        );

        return $urlFirmada;
    }


//RUTINA DEDICADA, GUARDAR DOCUMENTOS BUCKET GCP /GCP
function saveDocumentoBucketGoogle($Documento, $identificador, $Carpeta) {

    $storage = new StorageClient([
        'keyFilePath' => config('services.google_cloud.key_file'),
    ]);

    $bucket = $storage->bucket('documentosea2');

    if ($Carpeta !== 'CATEGORIZACION') {
        $extension = $Documento->extension(); // Solo si es UploadedFile
        $fileName = generadorNombresDocumentos().'.'.$extension;
    }


    switch($Carpeta) {

        case 'DOCUMENTOS' :

            $objectName = 'PROYECTOS/'.$identificador.'/'.$Carpeta.'/'.$fileName;

            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

              return  str_replace('PROYECTOS', '',  $objectName);

            break;

        case 'DOCUMENTOSVARIOS':

            $objectName = $Carpeta . '/' . $fileName;
            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

            return  str_replace('DOCUMENTOSVARIOS', '',  $objectName);

            break;

        case 'RESOLUCIONES':

            $objectName = 'PROYECTOS/'.$identificador.'/'.$Carpeta.'/'.$fileName;

            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

              return  str_replace('PROYECTOS', '',  $objectName);

            break;

        case 'OBSERVACIONES' :

            $objectName = 'PROYECTOS/'.$identificador.'/'.$Carpeta.'/'.$fileName;

            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

              return  str_replace('PROYECTOS', '',  $objectName);

            break;

        case 'FIANZAS' :

            $objectName = 'PROYECTOS/'.$identificador.'/'.$Carpeta.'/'.$fileName;

            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

              return  str_replace('PROYECTOS', '',  $objectName);

            break;

        case 'CONSULTA_PUBLICA' :

            $objectName = 'PROYECTOS/'.$identificador.'/'.$Carpeta.'/'.$fileName;

            $bucket->upload (
                fopen($Documento->getRealPath(), 'r'),
                ['name' => $objectName]
            );

              return  str_replace('PROYECTOS', '',  $objectName);

              break;


        case 'CATEGORIZACION' :

            $fileName = $identificador . '_' . date('Ymdhis') . '.kml';
            $objectName = 'PROYECTOS/' . $identificador . '/' . $Carpeta . '/' . $fileName;

            $tempStream = fopen('php://temp', 'r+');

            if ($tempStream === false) {
                throw new \Exception('No se pudo abrir el stream temporal para el archivo KML.');
            }

            fwrite($tempStream, $Documento);
            rewind($tempStream);

            $bucket->upload($tempStream, ['name' => $objectName]);

            return str_replace('PROYECTOS', '', $objectName);

            break;

        }

}

    //GENERADOR DE NOMBRES DE ARCHIVOS
    function generadorNombresDocumentos() {

        $documentName = Str::random(100);
        return $documentName;

    }


if(!function_exists('GetNotifications')) {
    function GetNotifications(){
        return DB::table('NOTIFICACION_EMAIL')->where('visto')
        ->where('id_usuario_destino', Session::get('id_usuario'))->count();
    }
}

if(!function_exists('VerDocumento')) {
    function VerDocumento($url, $migrado, $evaluacion, $tipo, $urlFull = 1){
        return route('ver-documento', [$evaluacion, isset($migrado) ? $migrado : 0, str_replace('/', '-', $url), $tipo, $urlFull]);
    }
}

if(!function_exists('SaveDoc')) {
    function SaveDoc($Documento, $IdProyecto, $Carpeta) {
      /*
        $extension = $Documento->extension();
        $carpeta = '/PROYECTOS/' . $IdProyecto . '/' . $Carpeta;
        $url = Storage::disk('s3')->put($carpeta, $Documento, ['extension' => ".$extension"]);
       */
     return  saveDocumentoBucketGoogle($Documento, $IdProyecto, $Carpeta);
       // return  str_replace('PROYECTOS', '',  $url);
    }
}

if(!function_exists('EnviarCorreo')) {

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

