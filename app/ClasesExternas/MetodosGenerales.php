<?php

namespace App\ClasesExternas;

use Exception;
use App\Models\Pregunta;
use App\Models\Municipio;
use App\Models\Departamento;
use App\Models\Distrito;
use App\Models\MunicipioMTP;
use App\Mail\SendMailMailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MetodosGenerales {

    public static $Esquema = '';
    public $EsquemaInstancia = '';

    public static function GetDepartamentos() {
        
        $Departamentos = Departamento::all();

        for($i = 0; $i < count($Departamentos); $i++){
            $Departamentos[$i]->Municipios = Municipio::where('DEPA_ID', $Departamentos[$i]->DEPA_ID)->get();
        }
        return $Departamentos;
    }

    public static function GetDepartamentosCate() {
        
        $Departamentos = Departamento::all();
        return $Departamentos;
    }

    public static function obtenerMunicipios($departamentoId) {
       $municipios = Municipio::where('DEPA_ID', $departamentoId)->get();
       return response()->json($municipios);
    }

    public static function GetDistritos() {
        $Municipios = MunicipioMTP::all(); 

        for($i = 0; $i < count($Municipios); $i++){
            $Municipios[$i]->Distritos = Distrito::where('MUNI_ID', $Municipios[$i]->MUNI_ID)->get();
        }
        
        return $Municipios;
    }

    public static function PregBySector($Campo, $Valor){

        return Pregunta::where('PREG_ACTIVO', 1)->where('PRED_ID', 0)->where($Campo, $Valor)->join('seccion_formulario', 'pregunta.SECF_ID','seccion_formulario.SECF_ID')
        ->leftjoin('pregunta_accion', 'pregunta_accion.PREG_ID', 'pregunta.PREG_ID')->
        select('pregunta.PREG_ID','PREG_LONGITUD', DB::raw('IF(ISNULL(PREA_ID),0,1) as DEPENDE'),'PREG_NOMBRE','SECT_ID', 'TIPE_ID', 'PRED_ID','SECF_NOMBRE', 'pregunta.SECF_ID','PREG_AYUDA')->orderBy('PREG_ORDEN')->get();
    }



    public static function EnviarCorreo($Correos, $Asunto, $info){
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

            $mail = new SendMailMailable($Asunto, $info);
            Mail::to($Correos)->send($mail);
        }catch(Exception $ex){  }
    }

    public function SelectQuery($Query, $Parametros){
        return DB::select($Query, $Parametros);
    }

    public function DeleteQuery($Query, $Parametros){
        return DB::delete($Query, $Parametros);
    }

    public function UpdateQuery($Query, $Parametros){
        return DB::update($Query, $Parametros);
    }

    public function InserttQuery($Query, $Parametros){
        return DB::insert($Query, $Parametros);
    }
}
