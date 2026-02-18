<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Evaluacion;
use App\Models\Parametro;
use App\Models\Proyecto;
use App\Models\ProyectoDetalleInventario;
use App\Models\ProyectoInventario;
use App\Models\DatosSeaIntegrado;
use App\Models\TipoMatpel;
use App\Models\ListDesResMatpel;
use App\Models\ListSustanciasMatpel;
use App\Models\ClaseSustanciasMatpel;
use App\Models\DivisionSustanciasMatpel;
use App\Models\ConveniosMatpel;
use App\Models\Departamento;
use App\Models\TipoVehiculoMatpel;
use App\Models\TipoDocMatpel;
use App\Models\Municipios;
use App\Models\Departamentos;
use App\Models\Municipio;
use App\Models\Tipo_Titular;
use App\Models\TramiteConductoresMatpel;
use App\Models\Distrito;
use App\Models\MunicipioMTP;
use App\Models\Tipo_Titular_Datos;
use App\Models\TipoPresentacionMatpel;
use App\Models\Actividad;
use App\Models\Estado_General;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{
    public function GetResolucion($id){

        $documento = Evaluacion::where('proy_id', $id)->where('EVAL_ACTIVO', 1)->first();
        Session::put('url_docs', Parametro::find(3)->PARA_VALOR);
        return redirect(DocMigrado($documento->EVAL_RESPUESTAADJUNTO, $documento->EVAL_MIGRADO));
    }

    public function poligonos(Request $request){
        return $this->getInfo($request, 'Polygon', 'GetPoligono');
    }

    public function proyectos(Request $request){
        return  $this->getInfo($request, 'Point', 'GetPunto');
    }

    public function poligonosEnded(Request $request){
        return $this->getInfo($request, 'Polygon', 'GetPoligono', true);
    }

    public function proyectosEnded(Request $request){
        return $this->getInfo($request, 'Point', 'GetPunto', true);
    }

    public function DenunciaProximity(Request $request){
        return $this->getInfo($request, 'Point', 'GetPunto', true, 'GetProximity');
    }

/*Definición de métodos para levantamiento de datos de geocumplimiento*/
    public function planLagunaInventario($sector = 1){
        return $this->getInfoProyectoDetalleInventario($sector);

    }

    public function playaTuncoInventario($sector = 2){
        return $this->getInfoProyectoDetalleInventario($sector);
    }

    public function lagoCoatepequeInventario($sector = 3){
        return $this->getInfoProyectoDetalleInventario($sector);

    }


//METODO QUE OBTIENE LOS DATOS PARA GEOCUMPLIMIENTO AMBIENTAL
    private function GetData($info, $ended){
        $muni = $info->get('municipio');
        $depa = $info->get('departamento');
        $cate = $info->get('categoria');
        $sect = $info->get('sector');
        $year = $info->get('year');

        $query = Proyecto::select('proyecto.PROY_ID', 'PROY_IDENTIFICADOR', 'PROY_NOMBRE', 'PROY_FCREACION', 'SECT_NOMBRE', 'PROY_MONTO', 'ESTG_NOMBRE',
        'proyecto.CATE_ID', 'PROY_UBICACION', 'PROY_DIRECCION', 'PROY_INICIALIDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'AREA', 'SECT_NOMBREGENERAL')
        ->join('categorizacion as c', 'c.cate_id', 'proyecto.cate_id')->join('sector as s', 's.sect_id', 'proyecto.sect_id')
        ->where('PROY_GEOACTIVO', 1);

        if($ended){
            $query = $query->join('evaluacion as e', 'e.proy_id', 'proyecto.proy_id')->distinct()
            ->where('eval_activo', 1)->where('eg.estg_id', 3)->join('actividad as a', 'a.acti_id', 'e.acti_id');
        }else{
            $query = $query->whereIn('eg.estg_id', [1, 2, 5, 8])->join('actividad as a', 'a.acti_id', 'proyecto.acti_id')->limit(25000);
        }

        $query = $query->join('estado_general as eg', 'eg.estg_id', 'a.estg_id');


        if( isset($muni)  ){
            $query = $query->join('municipio as m','m.muni_id','proyecto.muni_id')->where('muni_nombre', 'like', "%$muni%");
        }else if( isset($depa)  ){
            $query = $query->join('municipio as m','m.muni_id','proyecto.muni_id')
            ->join('departamento as d','d.depa_id','m.depa_id')->where('depa_nombre', 'like', "%$depa%");
        }

        if(isset($cate)){
            $query = $query->where('e.CATE_ID', $cate);
        }

        if( isset($year)  ){
            $query = $query->whereYear('EVAL_FECHAAPROBACION', $year);
        }

        if( isset($sect)  ){
            $query = $query->where('sect_nombre', 'like', "%$sect%");
        }

        return $query->get();
    }

    private function GetProximity($info){


        $rlat0 = deg2rad($info->get('latitud'));
        $rlng0 = deg2rad($info->get('longitud'));
        $radioBase = 1000;
        $proyectos = [];

        $Registros = Proyecto::where('proy_ubicacion', 'like', '%),(%')
        ->where('PROY_GEOACTIVO', 1)->get(['proy_id', 'proy_ubicacion']);

        foreach($Registros as $item){

            $cadenaCoor = explode('),(', $item->proy_ubicacion);
            $cadenaCoor = str_replace('(', '', $cadenaCoor[0]);
            $punto = explode(',', $cadenaCoor);
            $lat1 = (float)$punto[0];
            $lng1 = (float)$punto[1];
            $rlat1 = deg2rad($lat1);
            $rlng1 = deg2rad($lng1);

            $lonDelta = $rlng1 - $rlng0;

            $distance = (6371000 *
                acos(
                    cos($rlat0) * cos($rlat1) * cos($lonDelta) +
                        sin($rlat0) * sin($rlat1)
                )
            );

            if ($distance < $radioBase) {
                $proyectos[] = $item->proy_id;
            }
        }

        return Proyecto::select('PROY_ID', 'PROY_IDENTIFICADOR', 'PROY_NOMBRE', 'PROY_FCREACION', 'SECT_NOMBRE',
         'PROY_MONTO', 'ESTG_NOMBRE', 'CATE_NOMBRE', 'PROY_UBICACION', 'PROY_DIRECCION', 'PROY_INICIALIDENTIFICADOR',
          'PROY_ANIOIDENTIFICADOR')->join('categorizacion as c', 'c.cate_id', 'proyecto.cate_id')->join('sector as s', 's.sect_id', 'proyecto.sect_id')
        ->join('actividad as a', 'a.acti_id', 'proyecto.acti_id')->join('estado_general as eg', 'eg.estg_id', 'a.estg_id')
        ->whereIn('proy_id', $proyectos)->get();

    }

    public function getPreguntasDetalleInventario($idProyectoIn){

        return ProyectoDetalleInventario::where('ID_PROY_IN', $idProyectoIn)
        ->join('CATALOGO_PREGUNTAS_INVENTARIO', 'PROYECTOS_DETALLE_INVENTARIO.ID_PREG','CATALOGO_PREGUNTAS_INVENTARIO.ID_PREG')
        ->select('PREGUNTA', 'PROYD_VALOR')->get();

    }

    public function getInfoProyectoDetalleInventario($sector){
        $data = ["type" => "FeatureCollection", 'features' => []];
        $datop = ["type" => "Feature", 'geometry' => ['type' => 'Point']];

        $query = ProyectoInventario::where('PROY_GEOCACTIVO', 1)->where('ID_SECT_IN',$sector)->get();
        $lon = 0;
        $lat = 0;

        foreach($query as $item){
            $preguntas = $this->getPreguntasDetalleInventario($item->ID_PROY_IN);
            $coor = $this->GetPuntos($item->GEOREFERENCIA);
            if(isset($coor[1])) {
                $coordenadas = $coor[0].",".$coor[1];
                $lon = $coor[0];
                $lat = $coor[1];
            }
            else{
                 $coordenadas = "0,0";
                 $lon = 0;
                 $lat = 0;
             }

            $datop['id'] = $item->ID_PROY_IN;
            $datop['properties']['id'] = $item->ID_PROY_IN;
            $datop['properties']['sec_in'] = $item->ID_SECT_IN;
            $datop['properties']['color'] = 'red';
            $datop['properties']['nombre'] = $item->NOMBRE_PROY_IN;
            $datop['properties']['representante'] = $item->REPRESENTANTE_LEGAL;
            $datop['properties']['contacto'] = $item->NOMBRE_CONTACTO;
            $datop['properties']['telefono'] = $item->TELEFONO_CONTACTO;
            $datop['properties']['correo'] = $item->CORREO_CONTACTO;
            $datop['properties']['direccion'] = $item->DIRECCION_COMPLETA;
            $datop['properties']['observaciones'] = $item->OBSERVACIONES;
            $datop['properties']['fecha'] = $item->FECHA_INGRESO;
            $datop['properties']['georeferencia'] = $item->GEOREFERENCIA;
            $datop['properties']['lon'] =$lon;
            $datop['properties']['lat'] =$lat;
            $datop['properties']['preguntas']= $preguntas;
            $datop['geometry']['coordinates'] =$coor;
            if($datop['geometry']['coordinates'][0] != '0,0'){
                array_push($data['features'], $datop);
            }

        }

        header('Access-Control-Allow-Origin: *');
        return  response()->json($data);

    }
    //ventanilla de matpel
    public function getInfoProyectosApiTramites($id_proyecto){

        $data = ["type" => "FeatureCollection", 'features' => []];
        $datop = ["type" => "Feature", 'geometry' => ['type' => 'Point']];

        $query = DatosSeaIntegrado::where('ID_PROYECTO',$id_proyecto)->get();
        $lon = 0;
        $lat = 0;
        Log::info($query);

        foreach($query as $item){

            $coor = $this->GetPuntos($item->UBICACION);
            if(isset($coor[1])) {
                $coordenadas = $coor[0].",".$coor[1];
                $lon = $coor[0];
                $lat = $coor[1];
            }
            else{
                 $coordenadas = "0,0";
                 $lon = 0;
                 $lat = 0;
             }

            $datop['id'] = $item->ID_PROYECTO;
            $datop['properties']['id'] = $item->ID_PROYECTO;
            $datop['properties']['identificador'] = $item->IDENTIFICADOR;
            $datop['properties']['proyecto'] = $item->PROYECTO;
            $datop['properties']['titular'] = $item->TITULAR;
            $datop['properties']['fecha_ingreso'] = $item->FECHA_INGRESO;
            $datop['properties']['actividad'] = $item->ACTIVIDAD;
            $datop['properties']['estado_proyecto'] = $item->ESTADO_GENERAL;
            $datop['properties']['categoria'] = $item->CATEGORIZACION;
            $datop['properties']['sector'] = $item->SECTOR;
            $datop['properties']['sector_general'] = $item->SECTOR_GENERAL;
            $datop['properties']['distrito'] = $item->MUNIC;
            $datop['properties']['municipio'] = $item->MUNIC;
            $datop['properties']['departamento'] = $item->DEPTO;
            $datop['properties']['lon'] =$lon;
            $datop['properties']['lat'] =$lat;
            $datop['geometry']['coordinates'] =$coor;
            $datop['documentos'] = $item->MONTO;
            if($datop['geometry']['coordinates'][0] != '0,0'){
                array_push($data['features'], $datop);
            }
        }

        header('Access-Control-Allow-Origin: *');
        return  response()->json($data);

    }

    public function getCatalogosMatpel(){
        $data = ["type" => "FeatureCollection", 'features' => []];
        $datop = ["type" => "Feature"];

        $tipoMatpel = TipoMatpel::all();
        $listDR = ListDesResMatpel::all();
        $listSustancias = ListSustanciasMatpel::all();
        $clasSustancia = ClaseSustanciasMatpel::all();
        $divSustancia = DivisionSustanciasMatpel::all();
        $convMatpel = ConveniosMatpel::all();
        $tipoVehiculo = TipoVehiculoMatpel::all();
        $tipoDoc = TipoDocMatpel::all();
        $depa = Departamentos::select('DEPA_ID','DEPA_NOMBRE')->get();
        $muni = MunicipioMTP::all();
        $dist = Distrito::select('DIST_ID','MUNI_ID','DIST_NOMBRE')->get();
        $tipoTitular = Tipo_Titular::all();
        $tipoDatos = Tipo_Titular_Datos::all();
        $tipoPresentacion = TipoPresentacionMatpel::all();
        $actiList = Actividad::select('ACTI_ID','ACTI_NOMBRE','ESTG_ID')->get();
        $estadoList = Estado_General::all();

        return response()->json([
            'status' => '200',
            'tipo presentación' => $tipoPresentacion,
            'tipo materiales' => $tipoMatpel,
            'listado de desechos y residuos' => $listDR,
            'listado de sustancias' => $listSustancias,
            'clases' => $clasSustancia,
            'division' => $divSustancia,
            'convenios' => $convMatpel,
            'clase de vehiculos' => $tipoVehiculo,
            'distritos' => $dist,
            'municipios' => $muni,
            'departamentos' => $depa,
            'tipo de persona' => $tipoTitular,
            'tipo titular datos' => $tipoDatos,
            'tipo documento' => $tipoDoc,
            'actividad de proyectos' => $actiList,
            'estados de proyectos' => $estadoList
        ]);
    }
    //fin API Ventanilla matpel

    private function getInfo($info, $type, $metodo, $ended = false, $MetodoDatos = 'GetData'){
        $data = ["type" => "FeatureCollection", 'features' => []];
        $datop = ["type" => "Feature", 'geometry' => ['type' => $type]];


        $query = $this->{$MetodoDatos}($info, $ended);
        $lon = 0;
        $lat = 0;
        foreach($query as $item){
            $coor = $this->{$metodo}($item->PROY_UBICACION);
           if(isset($coor[1])){
           $coordenadas = $coor[0].",".$coor[1];
           $lon = $coor[0];
           $lat = $coor[1];
           }
           else
           {
            $coordenadas = "0,0";
            $lon = 0;
            $lat = 0;
           }

            $datop['id'] = $item->PROY_ID;
            $datop['properties']['id'] = $item->PROY_ID;
            $datop['properties']['dga'] = $item->PROY_IDENTIFICADOR;
            $datop['properties']['color'] = 'red';
            $datop['properties']['cod'] = "{$item->PROY_INICIALIDENTIFICADOR}{$item->PROY_IDENTIFICADOR}-{$item->PROY_ANIOIDENTIFICADOR}";
            $datop['properties']['nom'] = $item->PROY_NOMBRE;
            $datop['properties']['sec'] = $item->SECT_NOMBRE;
            $datop['properties']['fec'] = $item->PROY_FCREACION;
            $datop['properties']['inv'] = $item->PROY_MONTO;
            $datop['properties']['est'] = $item->ESTG_NOMBRE;
            if($item->CATE_ID == 1){
                $datop['properties']['cat'] = "N1";
            }

            if($item->CATE_ID == 7){
                $datop['properties']['cat'] = "N2";
            }

            if($item->CATE_ID == 3){
                $datop['properties']['cat'] = "N3";
            }

            if($item->CATE_ID == 8){
                $datop['properties']['cat'] = "AUDITORIA";
            }
            $datop['properties']['area'] = $item->AREA;//agregado
            $datop['properties']['ubi'] = $item->PROY_DIRECCION;
            $datop['properties']['coordenadas'] =$coordenadas;
            $datop['properties']['lon'] =$lon;
            $datop['properties']['lat'] =$lat;
            $datop['geometry']['coordinates'] =$coor;
            if($datop['geometry']['coordinates'][0] != '0,0'){
                array_push($data['features'], $datop);
            }
        }
        // dd($coor);

        header('Access-Control-Allow-Origin: *');
        return  response()->json($data);
    }

    private function GetPoligono($ubicacion){

        try{
            $poligono = [];
            $puntos = explode('),(', $ubicacion);
            $puntos = str_replace(['(', ')'], ['',''], $puntos);

            foreach($puntos as $item){
                $data = explode(', ', $item);
                $poligono[] = [(float)$data[1], (float)$data[0]];
            }

            if(!isset($poligono[0])){
                return ['0,0'];
            }

            $poligono[] = $poligono[0];

            return [$poligono];
        }catch(Exception $ex){ }

        return ['0,0'];
    }

    private function GetPunto($ubicacion){

        try{
            $puntos = explode('),(', $ubicacion);
            $puntos = str_replace(['(', ')'], ['',''], $puntos);

            if(isset($puntos[0])){
                $data = explode(', ', $puntos[0]);
                return [(float)$data[1], (float)$data[0]];
            }
        }catch(Exception $ex){ }

        return ['0,0'];
    }


    private function GetPuntos($ubicacion){

        try{
            $puntos = explode('),(', $ubicacion);
            $puntos = str_replace(['(', ')'], ['',''], $puntos);

            if(isset($puntos[0])){
                $data = explode(',', $puntos[0]);
                return [(float)$data[1], (float)$data[0]];
            }
        }catch(Exception $ex){ }

        return ['0,0'];
    }
}
