<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Proyecto;
use App\Models\Usuario;
use App\Models\Actividad;
use App\Models\Documento;
use App\Models\DocumentosVarios;
use App\Models\Parametro;
use App\Models\Titulares;
use App\Models\Evaluacion;
use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use App\Models\Categorizacion;
use App\Models\Estado_General;
use App\Models\CambiosProyecto;
use App\Models\TecnicoProyecto;
use App\Models\ActividadControl;
use App\Models\ProyectoHelpDesk;
use App\Models\PrestadorProyecto;
use App\Models\HistorialActividad;
use App\Models\PrestadorServicios;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ValidarProyecto;
use App\Http\Requests\ValidarActividad;
use App\Models\ConsultaPublica;
use App\Models\Observacion;
use App\Models\SolicitudFianza;
use App\Models\TipoRespuesta;
use App\Models\Titular_Datos;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

use Illuminate\Support\Facades\Http;
use Google\Cloud\Storage\StorageClient;
use GuzzleHttp\Client;
use Illuminate\Http\Client\RequestException;
use FPDI\PDF;
use GuzzleHttp\Handler\Proxy;

class proyectoCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    

public function index() {
    Session::put('IdGrupo', 0);
    $Titulo = 'PROYECTOS';

    // 1. Obtención de Datos Principales (Con Filtros de Sesión)
    if(Session::get('NoAsignado', false)){
        Log::info('Filtro: No asignados');
        $data_req = $this->GetNoAsignados();
    } elseif(Session::get('filtroPendienteAsignacion', false)){
        Log::info('Filtro: Pendientes Asignación (48)');
        // Llamamos al método normal, el filtro se aplica dentro
        $data_req = $this->GetProyectsByRol(); 
    } else {
        Session::put('NoAsignado', false);
        $data_req = $this->GetProyectsByRol();
    }

    // 2. Cálculo del Contador de Pendientes (NUEVO)
    $pendientesCount = 0;
    // Validamos permiso para no ejecutar la consulta si no es necesario (Privilegio 26)
    if (Session::has('privilegios') && in_array(26, Session::get('privilegios'))) {
        $pendientesCount = $this->countPendientesAsignacion();
    }

    // 3. Catálogos para la Vista
    $estados = Estado_General::all();
    $actividades = Actividad::all();
    $categorias = Categorizacion::all();
    $user = Session::get("id_usuario");

    // 4. Paginación
    $data_req = $data_req->paginate(15)->withPath(route('proyectos.buscador'));

    // 5. Verificación de Usuario y Retorno de Vista
    $usuario = Usuario::find($user);

    if($usuario->USUA_CAMBIO_PASS == 1) {
        return view('main.usuario.reset-password');
    } else {
        return view('main.proyectos.index', compact(
            'data_req',
            'Titulo', 
            'estados', 
            'actividades', 
            'categorias', 
            'user', 
            'pendientesCount' // <--- Variable enviada a la vista
        ));
    }
}


    public function DescargarKml(Request $request){
        // dd($request->get('parametro'));
        try {
            $path = $request->get('parametro');

            // $file = Storage::disk('s3')->get($path);
            $file = Storage::disk('s3')->get("https://documentosea.s3.us-west-2.amazonaws.com/PROYECTOS/".$path);
            $path = $path;
            dd($path);
            Storage::disk('kml')->put($path, $file);

            return response()->file(storage_path() ."/app/public/". $path)->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
            dd($th);
        }

    }



    public function GenerarKml() {

    $Proyecto = Proyecto::find(Session::get('EvalActual')->PROY_ID);

    if (empty($Proyecto->PROY_ARCHIVOKML)) {
        // Procesar coordenadas
        $Coor = explode('),(', $Proyecto->PROY_UBICACION);
        $Coor[0] = str_replace('(', '', $Coor[0]);
        $Coor[count($Coor) - 1] = str_replace(')', '', $Coor[count($Coor) - 1]);

        $Coordenadas = '';
        foreach ($Coor as $item) {
            $data = explode(', ', $item);
            $Coordenadas .= $data[1] . ',' . $data[0] . ',1 ';
        }

        // Cierra el polígono
        $data = explode(', ', $Coor[0]);
        $Coordenadas .= $data[1] . ',' . $data[0] . ',1 ';

        // Crear contenido del archivo KML
        $Archivo = '<?xml version="1.0" encoding="UTF-8"?>
            <kml xmlns="http://www.opengis.net/kml/2.2">
            <Document>
                <Style id="transBluePoly">
                    <LineStyle><width>1.5</width></LineStyle>
                    <PolyStyle><color>7dff0000</color></PolyStyle>
                </Style>
                <Placemark>
                    <name>' . $Proyecto->PROY_ID . '</name>
                    <styleUrl>#transBluePoly</styleUrl>
                    <Polygon>
                        <extrude>1</extrude>
                        <altitudeMode>clampToGround</altitudeMode>
                        <outerBoundaryIs>
                            <LinearRing>
                                <coordinates>' . $Coordenadas . '</coordinates>
                            </LinearRing>
                        </outerBoundaryIs>
                    </Polygon>
                </Placemark>
            </Document>
            </kml>';

        // Guardar archivo en bucket
        $ruta = saveDocumentoBucketGoogle($Archivo, $Proyecto->PROY_ID, 'CATEGORIZACION');
        $Proyecto->PROY_ARCHIVOKML = $ruta;
        $Proyecto->save();

        //retornamos el archivo
        $objectPath = 'PROYECTOS'.$Proyecto->PROY_ARCHIVOKML;
        return redirect(obtenerDocumentoBucketGoogle($objectPath));

    } else {

        $objectPath = 'PROYECTOS'.$Proyecto->PROY_ARCHIVOKML;
        return redirect(obtenerDocumentoBucketGoogle($objectPath));

    }

}


    public function GetBolsonGrupo(){
        Session::put('NoAsignado', false);
        $Titulo = 'Bolsón de proyectos, Administrativo';
        Session::put('IdGrupo', Session::get('id_grupo'));
        $data_req = $this->GetProyectsByRol()->paginate();
        return view('main.proyectos.index', compact('data_req','Titulo'));
    }

    public function PreAnalisis(Request $request){
        if($request->Tipo == 1){
            Session::put('preanalisis', true);
        }else{
            Session::put('preanalisis', false);
        }
    }

    public function NoAsignados(Request $request){
    if($request->Tipo){
        Session::put('NoAsignado', true);
        
        // Importante: Apagar el otro filtro para evitar conflictos
        Session::put('filtroPendienteAsignacion', false); 
    }else{
        Session::put('NoAsignado', false);
    }
}


    public function filtrarVuc(Request $request){
        if($request->Tipo){
            Session::put('filtroVuc', true);
        }else{
            Session::put('filtroVuc', false);
        }

    }


    private function GetNoAsignados(){
        return Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')->leftjoin('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
        ->join('titular','titular.TITU_ID', 'proyecto.TITU_ID')->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
        ->join('evaluacion','evaluacion.PROY_ID','proyecto.PROY_ID')
        ->leftJoin('tecnico_proyecto','tecnico_proyecto.EVAL_ID','evaluacion.EVAL_ID')
        ->where('TECP_ID')
        #->where('PROY_ACTIVO', 1)
        ->where('EVAL_ACTIVO', 1)
        ->orderBy('PROY_ANIOIDENTIFICADOR')
        ->where(function($query){
            $query->where('PREANALISIS', 0);
            $query->orwhere('PREANALISIS');
        })->distinct()->orderBy('PROY_FCREACION')
        ->select('PROY_EVALUADORTEC','PROY_FACTIVIDAD','CATEGORIZACION','ESTG_NOMBRE', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR',
            'PROY_NOMBRE','TITU_NOMBRE','CATE_NOMBRE','PROY_FCREACION','ACTI_NOMBRE','proyecto.PROY_ID','proyecto.PROY_ITEM_VUC','proyecto.TRAMITE_DTC');
    }

    private function GetProyectosVuc() {
        return Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')->leftjoin('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
        ->join('titular','titular.TITU_ID', 'proyecto.TITU_ID')->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
        ->join('evaluacion','evaluacion.PROY_ID','proyecto.PROY_ID')
        ->leftJoin('tecnico_proyecto','tecnico_proyecto.EVAL_ID','evaluacion.EVAL_ID')
        #->where('PROY_ACTIVO', 1)
        ->where('EVAL_ACTIVO', 1)
        ->orderBy('PROY_ANIOIDENTIFICADOR')
        ->where('proyecto.PROY_ITEM_VUC','!=',NULL)
        ->where('CATEGORIZACION', 0)
        ->where(function($query){
            $query->where('PREANALISIS', 0);
            $query->orwhere('PREANALISIS');
        })->distinct()->orderBy('PROY_FCREACION')
        ->select('PROY_EVALUADORTEC','PROY_FACTIVIDAD','ESTG_NOMBRE', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR',
            'PROY_NOMBRE','TITU_NOMBRE','CATE_NOMBRE','PROY_FCREACION','ACTI_NOMBRE','proyecto.PROY_ID','proyecto.PROY_ITEM_VUC', 'proyecto.TRAMITE_DTC','proyecto.CATEGORIZACION');

    }

 

   
private function GetProyectsByRol($GrupoEvaluador = 0) {

    $Info = Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')
            ->leftjoin('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
            ->leftjoin('titular','titular.TITU_ID', 'proyecto.TITU_ID')
            ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID');

    // --- FILTRO AVANZADO: PENDIENTES DE ASIGNACIÓN ---
    if(Session::get('filtroPendienteAsignacion')){
        
        //$Info->where('proyecto.ACTI_ID', 48);

        $Info->whereExists(function($query) {
            $query->select(DB::raw(1))
                  ->from('evaluacion')
                  ->whereColumn('evaluacion.PROY_ID', 'proyecto.PROY_ID')
                  #->where('evaluacion.EVAL_ACTIVO', 1)
                  ->where('evaluacion.ACTI_ID', 48);
        });

        $Info->where(function($query) {
            $query->whereNotExists(function($subQuery) {
                $subQuery->select(DB::raw(1))
                    ->from('tecnico_proyecto as tp')
                    ->join('evaluacion as e', 'tp.EVAL_ID', '=', 'e.EVAL_ID')
                    ->whereColumn('e.PROY_ID', 'proyecto.PROY_ID')
                    ->where('e.EVAL_ACTIVO', 1)
                    ->where('e.ACTI_ID', 48)
                    ->where('tp.TIPA_ID', 1)
                    ->where('tp.TECP_ACTIVO', 1);
            })
            ->orWhereNotExists(function($subQuery) {
                $subQuery->select(DB::raw(1))
                    ->from('tecnico_proyecto as tp')
                    ->join('evaluacion as e', 'tp.EVAL_ID', '=', 'e.EVAL_ID')
                    ->whereColumn('e.PROY_ID', 'proyecto.PROY_ID')
                    ->where('e.EVAL_ACTIVO', 1)
                    ->where('e.ACTI_ID', 48)
                    ->where('tp.TIPA_ID', 2)
                    ->where('tp.TECP_ACTIVO', 1);
            });
        });
    }
    // --------------------------------------------------

    if(Session::has('Tecnicos-User')){
        $IdTecnicos = Session::get('Tecnicos-User');
    }else{
        $IdTecnicos = [Session::get('TECN_ID')];
    }

    switch(Session::get('perfil_id')) {
        case 3:
            if($GrupoEvaluador != 0) {
                $Info = $Info->join('evaluacion','evaluacion.PROY_ID','proyecto.PROY_ID')
                ->where('evaluacion.GRUE_ID', $GrupoEvaluador)->where('EVAL_ACTIVO', 1);
            }
            break;
        case 8:
            $Info = $Info->join('evaluacion','evaluacion.PROY_ID','proyecto.PROY_ID')
                ->join('tecnico_proyecto','tecnico_proyecto.EVAL_ID','evaluacion.EVAL_ID')
                ->whereIn('tecnico_proyecto.TECN_ID', $IdTecnicos)
                ->where('TECP_ACTIVO', 1);
            break;
        case 16:
            $Info = $Info->join('evaluacion','evaluacion.PROY_ID','proyecto.PROY_ID')
                ->join('tecnico_proyecto','tecnico_proyecto.EVAL_ID','evaluacion.EVAL_ID')
                ->whereIn('tecnico_proyecto.TECN_ID', $IdTecnicos)
                ->where('TECP_ACTIVO', 1)
                ->where('estado_general.ESTG_ID',3);
            return;
        default:
            break;
    }

    //return $Info->where('PROY_ACTIVO', 1)
    return $Info   
        ->orderBy('PROY_ANIOIDENTIFICADOR', 'desc')
        ->orderBy('PROY_FCREACION', 'desc')
        ->select(
            'PROY_EVALUADORTEC',
            'PROY_FACTIVIDAD',
            'ESTG_NOMBRE', 
            'PROY_INICIALIDENTIFICADOR', 
            'PROY_IDENTIFICADOR', 
            'PROY_ANIOIDENTIFICADOR',
            'CATEGORIZACION',
            'PROY_NOMBRE',
            'TITU_NOMBRE',
            'CATE_NOMBRE',
            'PROY_FCREACION',
            'ACTI_NOMBRE',
            'proyecto.PROY_ID',
            'proyecto.PROY_ITEM_VUC', 
            'proyecto.TRAMITE_DTC',
            'proyecto.DOT',
            
            // ▼ CORRECCIÓN AQUÍ: Cambiado t.TECN_NOMBRE por t.TECN_ALIAS ▼
            DB::raw("(SELECT GROUP_CONCAT(
                        CONCAT(t.TECN_ALIAS, '|', tp.TIPA_ID) 
                        SEPARATOR ';;')
                      FROM tecnico_proyecto tp
                      INNER JOIN tecnico t ON tp.TECN_ID = t.TECN_ID
                      INNER JOIN evaluacion e_sub ON tp.EVAL_ID = e_sub.EVAL_ID
                      WHERE e_sub.PROY_ID = proyecto.PROY_ID
                      AND e_sub.EVAL_ACTIVO = 1
                      AND tp.TECP_ACTIVO = 1
                      AND tp.TIPA_ID IN (1, 2)
                     ) as LISTA_TECNICOS_ASIGNADOS")
        )
        ->groupBy('proyecto.PROY_ID');
}







    public function detallecate($IdProyecto){
        $Proyecto = Proyecto::where('PROY_ID', $IdProyecto)->select('PROY_ID','ID_TRAMITE_MATPEL','NUMERO_CONTROL_INTERNO_MATPEL','PROY_NOMBRE','SECT_NOMBRE','PROY_MONTO','PROY_DESCRIPCION','DEPA_NOMBRE','MUNI_NOMBRE','PROY_DIRECCION','PROY_UBICACION', 'PROY_MIGRADO','PROY_ITEM_VUC','CATEGORIZACION')
                ->join('sector','sector.SECT_ID','proyecto.SECT_ID')->leftjoin('municipio','municipio.MUNI_ID','proyecto.MUNI_ID')->leftjoin('departamento','departamento.DEPA_ID','municipio.DEPA_ID')->first();


        $Preguntas = DB::select('select PRDC_ID, PROY_ID,pdc.PREG_ID, pdc.SECT_ID, CATEGORIZO, case when  p.SECF_ID = 4 then case when pdc.PRDC_VALOR=0 then "No" else "Si" end else pdc.PRDC_VALOR end as Valor,
                p.SECF_ID, pdc.PRDC_PONDERACION,c.CATE_NOMBRE,p.TIPE_ID,p.PREG_NOMBRE, SECF_NOMBRE ,case when c.CATE_ID = 2  then pdc.PRDC_PONDERACION end as "N2",case when c.CATE_ID = 3  then pdc.PRDC_PONDERACION end as "N3"
                ,case when c.CATE_ID = 4  then pdc.PRDC_PONDERACION end as "NV",case when c.CATE_ID = 1  then pdc.PRDC_PONDERACION end as "N1" from proyecto_detalle_categorizacion pdc
                inner join pregunta p on p.PREG_ID = pdc.PREG_ID inner join seccion_formulario sf on sf.SECF_ID = p.SECF_ID left join categorizacion c on c.CATE_ID = pdc.CATE_ID where PROY_ID = ? order by SECF_ORDEN', [$IdProyecto]);

        $Coor = explode('),(', $Proyecto->PROY_UBICACION);
        $Coor[0] = str_replace("(",'', $Coor[0]);
        $Coor[count($Coor) - 1] = str_replace(')','',$Coor[count($Coor) - 1]);

        $Coordenadas = '';
        try{

            foreach($Coor as $Item){
                $Data = explode(', ', $Item);
                $Coordenadas .= $Data[1] . ',' . $Data[0] . ',';
            }
            $Coordenadas = substr($Coordenadas, 0, -1);
        }catch(Exception $ex){

        }

        $SeaExterno = Parametro::find(8)->PARA_VALOR;

        if ($Proyecto->CATEGORIZACION == 1) {

            $categorizacion = new CategorizacionController();

           return  $categorizacion->obtenerRai($IdProyecto);

        }elseif ($Proyecto->ID_TRAMITE_MATPEL != 0){
            return redirect()->route('view-tramites-matpel',['idTramite'=>$Proyecto->ID_TRAMITE_MATPEL]);

        } else {

            return view('main.proyectos.detalle_categorizacion',
            compact('Proyecto','Preguntas', 'Coordenadas','SeaExterno'));
        }

    }

    public function buscador($estado = 0, $actividad = 0, $fecha = 0, $categoria = 0, $palabra = ''){
        $query = $palabra;

        if(Session::get('preanalisis')){
            $data_req = $this->GetProyectsByRol(0, 1);
        }if(Session::get('filtroVuc')){
            $data_req = $this->GetProyectosVuc();
        }else{
            if(!Session::get('NoAsignado')){
                $data_req = $this->GetProyectsByRol(Session::get('IdGrupo'));
            }else{
                $data_req = $this->GetNoAsignados();
            }
        }

        if($estado > 0){
            $data_req = $data_req->where('actividad.ESTG_ID', $estado);
        }

        if($actividad > 0){
            $data_req = $data_req->where('proyecto.ACTI_ID', $actividad);
        }

        if( str_contains($fecha, '-') ){
            $data_req = $data_req->where('PROY_FACTIVIDAD', $fecha);
        }

        if($categoria > 0){
            $data_req = $data_req->where('proyecto.CATE_ID', $categoria);
        }

         if($palabra){
        // Limpiamos espacios
        $query = trim($palabra);

        // ABRIMOS UN PARÉNTESIS GLOBAL (where function)
        // Esto asegura que se cumpla: (Filtros de Rol/Estado) Y (Cualquiera de las condiciones de búsqueda)
        $data_req = $data_req->where(function($busquedaGeneral) use ($query){
            
            // GRUPO 1: Búsqueda en columnas de texto
            $busquedaGeneral->where(function($texto) use ($query){
                $texto->where('proyecto.PROY_NOMBRE', 'LIKE', '%'.$query.'%')
                      ->orWhere('titular.TITU_NOMBRE', 'LIKE', '%'.$query.'%')
                      ->orWhere('proyecto.TRAMITE_DTC', 'LIKE', '%'.$query.'%');
            })
            // GRUPO 2: Búsqueda por Identificador (Concatenado)
            // Usamos orWhere aquí para unirlo al GRUPO 1 dentro del paréntesis global
            ->orWhere(DB::raw('concat(concat(proyecto.PROY_INICIALIDENTIFICADOR, proyecto.PROY_IDENTIFICADOR, "-", if(ISNULL(proyecto.PROY_ANIOIDENTIFICADOR), "0", proyecto.PROY_ANIOIDENTIFICADOR)))'), 'like', '%'.$query.'%');
        });
    }


        
        $data_req = $data_req->paginate(15)->withPath(route('proyectos.buscador', [$estado, $actividad, $fecha, $categoria, $palabra]));

        return view('main.proyectos.data', compact('data_req'));

    }

    public function crear(Request $request)
    {
        $datos = [
            'accion'   => 'guardar'
        ];
        return view('main.proyectos.crear', compact('datos'));
    }

    public function guardar(ValidarProyecto $request)
    {
        try {
            Proyecto::create($request->validated());
            return $this->vista();
        } catch (\Throwable $th) {
            return response()->json(['mensaje' => 'err']);
        }

    }

    public function refrescar(Request $request)
    {
        return $this->vista();
    }

    public function editar(Request $request, $id)
    {
        $datos = [
            'info' => Proyecto::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.proyectos.crear', compact('datos'));
    }

    public function actualizar(ValidarProyecto $request, $id)
    {
        Proyecto::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    public function eliminar(Request $request, $id)
    {
        try {
            Proyecto::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Proyecto::with(array('titulares','estado_general', 'actividades' => function($query){
            $query->select('*');
        }, 'categorizacion' => function($query){
            $query->select('CATE_ID', 'CATE_NOMBRE');
        }))->orderBy('PROY_ID', 'desc')->paginate(50);
        return view('main.proyectos.data', compact('data_req'));
    }

    public function detalle($id){

        $proyecto = Proyecto::where('proyecto.PROY_ID', $id)->where('titular_datos.ESTADO',1)
            ->leftjoin('titular', 'proyecto.TITU_ID', '=', 'titular.TITU_ID')
            ->join('sector', 'proyecto.SECT_ID', '=', 'sector.SECT_ID')
            ->join('actividad', 'proyecto.ACTI_ID', '=', 'actividad.ACTI_ID')
            ->leftjoin('estado_general', 'actividad.ESTG_ID', 'estado_general.ESTG_ID')
            ->leftjoin('municipio', 'titular.MUNI_ID', '=', 'municipio.MUNI_ID')
            ->leftjoin('departamento', 'municipio.DEPA_ID', '=', 'departamento.DEPA_ID')
            ->leftjoin('titular_datos', 'titular.TITU_ID', '=', 'titular_datos.TITU_ID')
            ->leftjoin('tipo_titular_datos', 'titular_datos.TITDA_ID', '=', 'tipo_titular_datos.TITDA_ID')
            ->leftjoin('tipo_titular', 'titular.TIPE_ID', '=', 'tipo_titular.TIPT_ID')
            ->leftjoin('relacion_titular', 'titular.RELT_ID', '=', 'relacion_titular.RELT_ID')
            ->select('proyecto.*', 'titular.*', 'ESTG_NOMBRE',
                     'sector.SECT_NOMBRE','actividad.ACTI_NOMBRE', 'municipio.*',
                     'departamento.*', 'titular_datos.*', 'tipo_titular.*', 'relacion_titular.*',
                     )->first();

        $evaluaciones = DB::select("select categorizacion.CATE_NOMBRE, tipo_asignacion.TIPA_NOMBRE, tecnico.TECN_ALIAS, usuario.USUA_NOMBRE, tecnico_proyecto.*
        from evaluacion, tecnico_proyecto, tipo_asignacion, tecnico, usuario, categorizacion
        WHERE evaluacion.PROY_ID = ? and tecnico_proyecto.EVAL_ID = evaluacion.EVAL_ID
        AND tipo_asignacion.TIPA_ID = tecnico_proyecto.TIPA_ID AND tecnico.TECN_ID =tecnico_proyecto.TECN_ID
        AND usuario.USUA_ID = tecnico_proyecto.USUA_ID AND categorizacion.CATE_ID = evaluacion.CATE_ID and TECP_ACTIVO = 1",[$id]);

        $evaluacionesInactivas = DB::select("select categorizacion.CATE_NOMBRE, tipo_asignacion.TIPA_NOMBRE, tecnico.TECN_ALIAS, usuario.USUA_NOMBRE, tecnico_proyecto.*
        from evaluacion, tecnico_proyecto, tipo_asignacion, tecnico, usuario, categorizacion
        WHERE evaluacion.PROY_ID = ? and tecnico_proyecto.EVAL_ID = evaluacion.EVAL_ID
        AND tipo_asignacion.TIPA_ID = tecnico_proyecto.TIPA_ID AND tecnico.TECN_ID =tecnico_proyecto.TECN_ID
        AND usuario.USUA_ID = tecnico_proyecto.USUA_ID AND categorizacion.CATE_ID = evaluacion.CATE_ID and TECP_ACTIVO = 0",[$id]);

        $Infoevaluacion = Evaluacion::where('PROY_ID', $id)->where('EVAL_ACTIVO','1')->orderBy('EVAL_ID','desc')->first();
        $evaluacionActiva = $Infoevaluacion->EVAL_ID;
        Session::put('EvalActual', $Infoevaluacion);
        //AGREGAMOS EL PROYECTO A UNA VARIABLE DE SESION PARA GESTIONAR EVALUACIONES
        Session::put('proyecto_activo',$id);

        //tab inicial ()
        $historial = $this->getHistorial($id);
        $categorias = Evaluacion::where('PROY_ID', $id)->join('categorizacion as c', 'c.cate_id', 'evaluacion.cate_id')->join('actividad as a', 'a.acti_id', 'evaluacion.acti_id')->select('CATE_NOMBRE', 'ESTG_ID', 'evaluacion.*')->distinct()->get();
        $Grupos = Actividad::select('ACTI_ID','ACTI_NOMBRE')->get();

        $Prestadores = PrestadorProyecto::where('prestador_proyecto.PROY_ID', $id)->where('prestador_calificacion.PROY_ID', $id)->join('prestadores_servicios_ambientales', 'id', 'ID_PRESTADOR')
        ->rightjoin('prestador_calificacion','id','prestador_calificacion.PRES_ID')->select('id','NOMBRE','GRADO_ACADEMICO','PRES_CALIFICACION',
        DB::raw('(select sum(PRES_CALIFICACION)/count(*) from prestador_calificacion pc where pc.PRES_ID = prestador_calificacion.PRES_ID) as Total'),'prestador_proyecto.PROY_ID')->first();

        $items = DB::select("select prestadores_servicios_ambientales.NOMBRE, prestadores_servicios_ambientales.NACIONALIDAD, prestadores_servicios_ambientales.FECHA_INGRESO, prestador_proyecto.*
        from prestador_proyecto, prestadores_servicios_ambientales
        WHERE prestador_proyecto.PROY_ID = ? and prestador_proyecto.ID_PRESTADOR = prestadores_servicios_ambientales.id",[$id]);

        $user = session::get("id_usuario");

        return view('main.proyectos.detalle',
        [
            'proyecto' => $proyecto,
            'evaluacionActiva' => $evaluacionActiva,
            'evaluaciones' => $evaluaciones,
            'categorias' => $categorias,
            'Grupos' => $Grupos,
            'historial' => $historial,
            'Prestadores' => $Prestadores,
            'items' => $items,
            'usuario' => $user,
            'evaluacionesInactivas' => $evaluacionesInactivas
         ]
        );
    }


    private function getHistorial($id){
        return HistorialActividad::where('evaluacion.PROY_ID', $id)
        ->join('tecnico', 'historial_actividad.TECN_ID', '=', 'tecnico.TECN_ID')
        ->join('actividad', 'historial_actividad.ACTI_ID', '=', 'actividad.ACTI_ID')
        ->join('evaluacion', 'historial_actividad.EVAL_ID', '=', 'evaluacion.EVAL_ID')
        ->join('categorizacion', 'evaluacion.CATE_ID', '=', 'categorizacion.CATE_ID')
        ->where('HISA_ACTIVO', 1)
        ->select('historial_actividad.*', 'categorizacion.*', 'tecnico.TECN_ALIAS', 'actividad.ACTI_NOMBRE','categorizacion.CATE_NOMBRE','categorizacion.CATE_DESCRIPCION'
            )->orderBy('categorizacion.CATE_ID')->orderBy('historial_actividad.created_at', 'desc')->get();
    }

    public function crearActividad(Request $request, $id){

        $procesos = DB::select("select DISTINCT categorizacion.CATE_NOMBRE,evaluacion.EVAL_FECHACATEGORIZACION,categorizacion.CATE_DESCRIPCION,actividad.ACTI_NOMBRE,
        estado_general.ESTG_NOMBRE, evaluacion.EVAL_ID from historial_actividad inner join tecnico on historial_actividad.TECN_ID = tecnico.TECN_ID inner join actividad on
        historial_actividad.ACTI_ID = actividad.ACTI_ID inner join estado_general inner join evaluacion on historial_actividad.EVAL_ID = evaluacion.EVAL_ID inner join
        categorizacion on evaluacion.CATE_ID = categorizacion.CATE_ID where evaluacion.PROY_ID = ? GROUP BY categorizacion.CATE_NOMBRE order by
        evaluacion.EVAL_FECHACATEGORIZACION desc",[$request->_iddepende]);

        $historial = $this->getHistorial($request->_iddepende);

        $categorias = DB::select("select DISTINCT `categorizacion`.`CATE_NOMBRE` from `historial_actividad` inner join `tecnico` on `historial_actividad`.`TECN_ID` = `tecnico`.`TECN_ID`
        inner join `actividad` on `historial_actividad`.`ACTI_ID` = `actividad`.`ACTI_ID` inner join `evaluacion` on `historial_actividad`.`EVAL_ID` = `evaluacion`.`EVAL_ID`
        inner join `categorizacion` on `evaluacion`.`CATE_ID` = `categorizacion`.`CATE_ID` where `evaluacion`.`PROY_ID` = ? order by categorizacion.CATE_ID", [$id]);

        $datos = [
            'idEvaluacion' => $id,
            'idDetalle' => $request->_iddepende,
            'procesos' => $procesos
        ];

        return view('main.proyectos.procesos', compact('datos','categorias'));
    }

    public function CambiarEvaluacion(Request $request){
        $Eval = Evaluacion::find($request->IdEvaluacion);
        Session::put('EvalActual', $Eval);
        return;
    }

    public function crearOperacion($tipo) {

        $historial = $this->getHistorial(Session::get('EvalActual')->PROY_ID);

        if($tipo == 0){
            $url = 'proyectos.guardar-actividad';
            $Grupos = self::GetControlDeActidades(Session::get('EvalActual')->ACTI_ID, Session::get('EvalActual')->CATE_ID);

            $datos = [
                'idEvaluacion' =>  Session::get('EvalActual')->EVAL_ID,
                'idDetalle' =>  Session::get('EvalActual')->PROY_ID
            ];

            return view('main.proyectos.operaciones', [
                'historial' => $historial,
                'Grupos' => $Grupos,
                'datos' => $datos,
                'url' => $url
            ]);


        }elseif($tipo==1){

            $url = 'proyectos.guardar-comentario';
            $Grupos = Actividad::wherein('ACTI_ID', [58,91,92])->get();

            $datos = [
                'idEvaluacion' =>  Session::get('EvalActual')->EVAL_ID,
                'idDetalle' =>  Session::get('EvalActual')->PROY_ID
            ];

            return view('main.proyectos.operaciones', [
                'historial' => $historial,
                'Grupos' => $Grupos,
                'datos' => $datos,
                'url' => $url
            ]);



        }else{

            $proyecto = session::get('proyecto_activo');

            $evaluaciones = Evaluacion::where('PROY_ID', $proyecto)->select('evaluacion.*')->get();
            $actividades = Actividad::all();


            return view('main.proyectos.gestionarEvaluaciones', compact('proyecto','evaluaciones', 'actividades'));


        }


    }

    public function guardarActividad(Request $request)
    {
        $histo = new HistorialActividad();
        $histo->HISA_ID = $request->HISA_ID;
        $histo->EVAL_ID = Session::get('EvalActual')->EVAL_ID;
        $histo->TECN_ID = Session::get('TECN_ID');
        $histo->ACTI_ID = $request->Actividad;
        $histo->PROY_ID = Session::get('EvalActual')->PROY_ID;
        $histo->HISA_COMENTARIOS = $request->Comentario;
        $histo->HISA_FECHAACTIVIDAD = date('Y-m-d H:i:s');
        $histo->HISA_ACTIVO = 1;

        $histo->save();
    }

    public static function GetControlDeActidades($IdActividad, $IdCategoria){

        return ActividadControl::where('actividad_control.ACTI_ID', $IdActividad)->where('actividad_control.CATE_ID', $IdCategoria)
        ->join('actividad as a', 'a.ACTI_ID', 'ACTI_ID_CONTROLADA')->select('a.ACTI_ID', 'a.ACTI_NOMBRE')->get();
    }

    public function ModalUbicacion(Request $request){
        return view('main.proyectos.ubicacion-mapa');
    }

    public function EliminarTecnico(Request $Data) {

        $Tecnico = TecnicoProyecto::find($Data->Id);
        $Tecnico->TECP_ACTIVO = 0;
        $Tecnico->TECP_FECHADESASIGNACION = date('Y-m-d H:i:s');
        $Tecnico->USUA_DESA_ID = Session::get('id_usuario');
        $Tecnico->save();

        $total = TecnicoProyecto::where('EVAL_ID', $Tecnico->EVAL_ID)->where('TECP_ACTIVO', 1)->count();
        if($total == 0){
            Proyecto::where('proy_id', Session::get('EvalActual')->PROY_ID)->update(['PROY_EVALUADORTEC' => '']);
        }

        try{

            $Template = histoActividadController::GetTemplateEmail(10);
            $TemplateCuerpo = $Template->FORC_FORMATO;
            $Asunto = $Template->FORC_ASUNTO;
            $info = histoActividadController::GetEmailByIdEntidad(Session::get('EvalActual')->PROY_ID);
            $Emails = TecnicoProyectoController::GetMailTecnico($Tecnico->TECN_ID);

            $TemplateCuerpo = str_replace(["#IDENTIFICADOR", "#PROYECTO", "#SECTOR", "#DESCRIPCION",  "#ANIO", "#INICIALIDENTIFICADOR"],
            [$info->PROY_IDENTIFICADOR, $info->PROY_NOMBRE, $info->SECT_NOMBRE, $info->PROY_DESCRIPCION, $info->PROY_ANIOIDENTIFICADOR, $info->PROY_INICIALIDENTIFICADOR],$TemplateCuerpo);

            $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
            $TemplateHtml = str_replace(["#CUERPO_EMAIL", "#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, histoActividadController::GetTemplateEmail(2)->FORC_FORMATO], $TemplateHtml);
            EnviarCorreo($Emails, $Asunto, $TemplateHtml);
        }catch(Exception $ex){ }

        //validamos proceso de automatizacion gooogle para desvincular del recurso al usuario//

        $automatizacion = GoogleController::validarAutomatizacionGoogle(Session::get('EvalActual')->PROY_ID);

        if($automatizacion == 1){

            GoogleController::desvincularUsuarioDirectorioDrive($Tecnico->TECN_ID, Session::get('EvalActual')->PROY_ID);

        }


        //validamos proceso de automatizacion gooogle para desvincular del recurso al usuario//

    }

    public function EliminarPrestador(Request $request){
        DB::delete('delete from prestador_proyecto where PROY_ID = ? and ID_PRESTADOR = ?', [$request->IdProyecto, $request->IdPrestador]);
        return '';
    }

    public function tabEvaluacionAmbiental($id) {

        $documentos = DocumentoController::listaDocumentos("EVALUACION_OTROS", $id);
        $EVAL_ID = Session::get('EvalActual')->EVAL_ID;

        return view('main.proyectos.detalle-tabs.evaluacion-ambiental.tab-evaluacion-ambiental',
                    ['documentos' => $documentos, 'PROY_ID' => $id, 'EVAL_ID' => $EVAL_ID]);
    }


    public static function listaTipoDocumentos($tablaReferencia){
        return TipoDocumento::where('tipd_estado', 1)->where('tipd_tipo', 'INTERNO')
        ->where('TABLA_REFERENCIA', $tablaReferencia)->orderBy('TIPD_NOMBRE')->distinct()->get();
    }

    public function tabModificacion($id){

        $proyecto = Proyecto::find($id);
        $titulares = Titulares::get();
        $PrestadorProyecto = PrestadorServicios::where('PROY_ID', $id)->join('prestador_proyecto','ID_PRESTADOR','id')->get();

        if(count($PrestadorProyecto) == 0){
            $Prestador = new PrestadorServicios();
            $Prestador->NOMBRE = 'SIN PRESTADOR AMBIENTAL';
        }else{
            $Prestador = $PrestadorProyecto[0];
        }

        $titularActual = Titulares::where("TITU_ID", $proyecto->TITU_ID)->first();
        return view('main.proyectos.detalle-tabs.modificacion.tab-modificacion', [ 'proyecto' => $proyecto, 'titulares' => $titulares, 'titularActual' => $titularActual, 'Prestador' => $Prestador ]);
    }

    public function tabDocumentos($id, $evaluacion = 0){

        if(!Session::has('EvalActual')){
            Session::put('EvalActual', Evaluacion::find($evaluacion));
        }

        $EvalActual = Session::get('EvalActual');

        $Salidas = self::GetDocsTab('SALIDA', $EvalActual['PROY_ID'])->get();
        $Entradas = self::GetDocsTab('ENTRADA', $EvalActual['PROY_ID'])->get();
        $baseUrl = Session::get('url_docs') . '/PROYECTOS';
        return view('main.proyectos.detalle-tabs.documentos.tab-documentos', compact('Salidas', 'Entradas', 'EvalActual','baseUrl'));
    }

    public static function GetDocsTab($Tipo, $IdProyecto){
        return Documento::where('DOCU_ESTADO',1)->where('TIPD_TIPO', $Tipo)->where('PROY_ID', $IdProyecto)->where('DOCU_APROBADO')->where('DOCU_EXTERNO')
        ->orwhere('DOCU_ESTADO', 1)->where('TIPD_TIPO', $Tipo)->where('PROY_ID', $IdProyecto)->where('DOCU_APROBADO', 1)->where('DOCU_EXTERNO', 1)
        ->join('evaluacion','evaluacion.EVAL_ID', 'documento.EVAL_ID')->join('categorizacion', 'categorizacion.CATE_ID', 'evaluacion.CATE_ID')
        ->join('tipo_documento', 'tipo_documento.TIPD_ID', 'documento.TIPD_ID')
        ->leftjoin('prestadores_servicios_ambientales', 'prestadores_servicios_ambientales.id', 'documento.ID_PRESTADOR')
        ->select('documento.created_at', 'CATE_NOMBRE', 'DOCU_NOTA', 'TIPD_NOMBRE','documento.DOCU_ID','DOCU_ADJUNTO', 'NOMBRE',
         'DOCU_MIGRADO', 'TIPD_NOMBRE AS tipo', 'documento.EVAL_ID', 'tipo_documento.*', 'documento.*')
        ->orderBy('documento.created_at', 'desc');
    }

    public function tabAuditoria($id){
        $Auditorias = DocumentoController::GetRegistrodeDocumentosTabla_Referencia('AUDITORIA', $id);
        $baseUrl = Session::get('url_docs') . '/PROYECTOS';
        return view('main.proyectos.detalle-tabs.auditoria.tab-auditoria',compact('Auditorias','baseUrl'));
    }

    public function tabHelpDesk($id){
        $lstHelpDesk = ProyectoHelpDesk::where("PROY_ID", $id)
        ->join('usuario', 'proyecto_help_desk.USUA_ID', '=', 'usuario.USUA_ID')
        ->select('proyecto_help_desk.*', 'usuario.USUA_NOMBRE')
        ->get();
        return view('main.proyectos.detalle-tabs.help-desk.tab-help-desk', ['lstHelpDesk' => $lstHelpDesk, 'PROY_ID' => $id]);
    }

    public function cambiarNombreProyecto(Request $request){

        $proyecto = Proyecto::find($request->PROY_ID);
        $user = Session::get("id_usuario");
        $data = [];

        $tipoCambio = "";
        $valorActual = "";
        $valorAnterior = "";
        $comentarios ="";
        $actibidadId = 0;
        if ($request->contenido == "CambioNombreProyecto") {
            //nombre proyecto
            $tipoCambio = "PROY_NOMBRE";
            $valorActual = $request->PROY_NOMBRE;
            $valorAnterior = $proyecto->PROY_NOMBRE;
            $comentarios = "NOTA: " .$request->CAMP_NOTAS . "| Se ha realizado cambio de nombre del proyecto: nombre anterior:" . $valorAnterior . "; nuevo nombre:" .$valorActual;
            $actibidadId = 45;
            $proyecto->PROY_NOMBRE = $request->PROY_NOMBRE;
        }else{
            //nombre entidad
            $tipoCambio = "TITU_ID";
            $valorActual = $request->TITU_ID;
            $valorAnterior = $proyecto->TITU_ID;
            $comentarios = "NOTA: " .$request->CAMP_NOTAS . "| Se ha realizado cambio de entidad del proyecto, entidad anterior:" . $valorAnterior . "; nueva entidad:" .$valorActual;
            $actibidadId = 46;
            $proyecto->TITU_ID = $request->TITU_ID;
        }

        $cambiosProyecto = new CambiosProyecto();
        $cambiosProyecto->CAMP_CAMBIO = $tipoCambio;;
        $cambiosProyecto->CAMP_VALORACTUAL = $valorActual;
        $cambiosProyecto->CAMP_VALORANTERIOR = $valorAnterior;
        $cambiosProyecto->PROY_ID = $request->PROY_ID;
        $cambiosProyecto->CAMP_NOTAS = $request->PROY_NOTA;
        $cambiosProyecto->COMP_FINSERT = date('Y-m-d H:i:s');
        $cambiosProyecto->USUA_ID = $user;
        $cambiosProyecto->CAMP_ACTIVO = 1;
        $cambiosProyecto->save();


        $historial = new HistorialActividad();
        $historial->EVAL_ID = Session::get('EvalActual')->EVAL_ID;
        $historial->TECN_ID = Session::get('TECN_ID');
        $historial->ACTI_ID = $actibidadId;
        $historial->PROY_ID = $request->PROY_ID;
        $historial->HISA_COMENTARIOS = $comentarios;
        $historial->HISA_FECHAACTIVIDAD = date('Y-m-d H:i:s');
        $historial->HISA_ACTIVO = 1;
        $historial->save();

        $proyecto->save();

        if ($request->contenido == "CambioNombreProyecto") {

                $historia = HistorialActividad::where('historial_actividad.PROY_ID', $request->PROY_ID)
                    ->join('tecnico', 'historial_actividad.TECN_ID', '=', 'tecnico.TECN_ID')
                    ->join('actividad', 'historial_actividad.ACTI_ID', '=', 'actividad.ACTI_ID')
                    ->join('evaluacion', 'historial_actividad.EVAL_ID', '=', 'evaluacion.EVAL_ID')
                    ->join('categorizacion', 'evaluacion.CATE_ID', '=', 'categorizacion.CATE_ID')
                    ->select('historial_actividad.*', 'tecnico.TECN_ALIAS', 'actividad.ACTI_NOMBRE','categorizacion.CATE_NOMBRE'
                )->orderBy("historial_actividad.HISA_ID","DESC")->first();

                                    //
            $rowTable = "<tr>
                            <th class='text-muted'>" . date('d/m/Y h:m a', strtotime($historia->HISA_FECHAACTIVIDAD) ) . "</th>
                            <th>". $historia->ACTI_NOMBRE. "</th>
                            <th class='text-muted'>". $historia->HISA_COMENTARIOS."</th>
                            <th>". $historia->TECN_ALIAS. "</th>
                            <th class='text-muted'>". $historia->HISA_DOCUMENTO ."</th>
                        </tr>";


            $data = array(
                "nombreActualizado" => $request->PROY_NOMBRE,
                "nuevaRow" => $rowTable
            );
        }

        return response()->json([
            'data' => $data,
            'contenido' => $request->contenido,
        ]);

    }

    public function EliminarActividad(Request $request){

        DB::update('update historial_actividad set HISA_ACTIVO = 0 WHERE HISA_ID = ? and HISA_ACTIVO = 1', [$request->HISA_ID]);

        $Eval = Session::get('EvalActual');

        $Actividad = HistorialActividad::orderBy('HISA_ID', 'desc')->where('eval_id', $Eval->EVAL_ID)->first();

        $Eval->ACTI_ID = $Actividad->ACTI_ID;
        Session::put('EvalActual', $Eval);
        histoActividadController::ActividadEvaluacion($Eval->EVAL_ID, $Eval->ACTI_ID);
        return '';
    }

    public function actualizarActividad(ValidarActividad $request, $id)
    {
        Actividad::findOrFail($id)->update($request->validated());
        return $this->detalle($id);
    }

    public function GetPdfView(Request $request)
    {
        $Proyecto = Proyecto::where('PROY_ID', $request->IdProyecto)->join('sector', 'sector.SECT_ID', 'proyecto.SECT_ID')->join('titular', 'titular.TITU_ID', 'proyecto.TITU_ID')->join('municipio', 'municipio.MUNI_ID', 'proyecto.MUNI_ID')
            ->join('departamento', 'departamento.DEPA_ID', 'municipio.DEPA_ID')->select(
                'PROY_NOMBRE',
                'SECT_NOMBRE',
                'PROY_MONTO',
                'PROY_DESCRIPCION',
                'PROY_UBICACION',
                'PROY_DIRECCION',
                'PROY_TIPOENTRADA',
                'PROY_IDENTIFICADOR',
                'PROY_INICIALIDENTIFICADOR',
                'PROY_ANIOIDENTIFICADOR',
                'MUNI_NOMBRE',
                'DEPA_NOMBRE',
                'TITU_NOMBRE'
            )->first();

        $Preguntas = DB::select('select PROD_ID, p.SECF_ID, SECF_NOMBRE, pd.PREG_ID, PREG_NOMBRE, if(TIPE_ID = 2, (select OPCI_NOMBRE from pregunta_opcion '
            . ' where PREO_ID = pd.PROD_VALOR), PROD_VALOR) as RESULTADO from proyecto_detalle pd inner join pregunta p on p.PREG_ID = pd.PREG_ID inner '
            . 'join seccion_formulario sf on sf.SECF_ID = p.SECF_ID where PROY_ID = ? order by SECF_ORDEN, PREG_ORDEN', [$request->IdProyecto]);

        return view('main.print.index', compact('Proyecto', 'Preguntas'));
    }


    public function prioridadProyecto($idProyecto,$prioridad){

        $proyecto = Proyecto::where('PROY_ID',$idProyecto)->first();

        $proyecto->PRIORIDAD = $prioridad;

        $proyecto->save();

        return $this->detalle($idProyecto);


    }

    //ESTE METOD REALIZA LA VISUALIZACION DE DOCUMENTO A TRAVEZ DE QR

    public function visualizarDocumentoFirma($idEvaluacion) {

        $datosEvaluacion = Evaluacion::where('EVAL_ID', $idEvaluacion)->select('PROY_ID', 'EVAL_RESPUESTAADJUNTO', 'EVAL_FECHAAPROBACION','EVAL_MIGRADO','TIPR_ID')->first();
        $datosProyecto = Proyecto::where('PROY_ID' , $datosEvaluacion->PROY_ID)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();
        $tipoRespuesta = TipoRespuesta::where('TIPR_ID', $datosEvaluacion->TIPR_ID)->select('TIPR_RESPUESTA')->first();


        if(is_null($datosEvaluacion->EVAL_RESPUESTAADJUNTO)) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";
        }else{

            $carpeta = 'PROYECTOS';
            if($datosEvaluacion->EVAL_MIGRADO==1){
                $urlDocumento = "http://seaweb.marn.gob.sv/pa_marn_docs/DOCUMENTOS/PROYECTOS" . $datosEvaluacion->EVAL_RESPUESTAADJUNTO;
            }else{

                //$urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$datosEvaluacion->EVAL_RESPUESTAADJUNTO", '+20 minutes');
                $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$datosEvaluacion->EVAL_RESPUESTAADJUNTO");
            }

        }



        return view('main.proyectos.visualizadorDocumento', compact('datosEvaluacion','datosProyecto','datosTitular', 'urlDocumento','tipoRespuesta'));

    }


    public function documentoNoCargado() {

        return view('main.proyectos.documentoNoCargado');

    }


    public function contarPaginasPDF($url) {

        try {
            $pdf = new PDF();
            $pageCount = $pdf->setSourceFile($url);
            return  $pageCount ;
        } catch (\Exception $e) {
            return 0;
        }
    }


    function SaveDocFromUrl($url, $IdProyecto, $Carpeta) {

            $fileContents = file_get_contents($url);
            $pathInfo = pathinfo($url);

            $extension = $pathInfo['extension'];

            $carpeta = '/PROYECTOS/' . $IdProyecto . '/' . $Carpeta;

            $urlArchivoGuardar = Storage::disk('s3')->put($carpeta, $fileContents, ['extension' => ".$extension"]);



            return  str_replace('PROYECTOS', '', $urlArchivoGuardar);
    }



    public function firmarDocumento(Request $request) {

            $carpeta = 'PROYECTOS';
            $evaluacion = Evaluacion::where('EVAL_ID', $request->idEvaluacion)->select('evaluacion.*')->first();
            $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID);
            $nombreDocumento = $evaluacion->EVAL_RESPUESTAADJUNTO;
            $urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$nombreDocumento", '+20 minutes');
            $timestamp = now()->timestamp;
            $user = Session::get("id_usuario");
            $usuario = Usuario::where('USUA_ID', $user)->first();
            $username = $usuario->ID_USUARIO_FIRMA;
            $password = $usuario->PASSWORD_USUARIO_FIRMA;
            $paginaFirma = $this->contarPaginasPDF($urlDocumento);

            $url = 'http://192.168.6.52/api/sign';
            $formData = [
                'url_in' => $urlDocumento,
                'url_out' => 'https://firmacer2.ambiente.gob.sv?file='. $timestamp . '.pdf',
                'env' => 'prod',
                'format' => 'pades',
                'username' => $username,
                'password' => $password,
                'pin' => $request->PinFirma,
                'level' => 'BES',
                'billing_username' => 'marn@pbs',
                'billing_password' => 'Billingmarn23',
                'npage' => '0',
                'img_bookmark' => 'uanataca',
                'img' => 'uanataca.argb',
                'paragraph_format' => '[{ "font" : ["Universal",10]," align ":" right","format ": [" Firmado digitalmente por:  $(CN)s"]}]',
                'img_bookmark' => 'uanataca',
                'img_name' => 'uanataca.argb',
            ];

            $response = Http::post($url, $formData);

            $result = $response->body();

            Log::info($result);

            $nombreArchivo = $timestamp . '.pdf';

            $urlFirmado = "https://firmacer2.ambiente.gob.sv/" . strval($nombreArchivo);


           $rutaGuardar = $this->SaveDocFromUrl($urlFirmado,$evaluacion->PROY_ID, 'RESOLUCIONES');

           $evaluacion->EVAL_RESPUESTAADJUNTO = $rutaGuardar;
           $evaluacion->save();
    }


    public function ingresarPinFirma($idEval){

        return view('main.proyectos.pinFirma', compact('idEval'));


    }


//VISUALIZADOR PARA OTROS TIPOS DE DOCUMENTOS DE ENTRADA MANUAL

    public function visualizarOtrosDocumentosFirma($idDocumento) {


        $datosDocumento = Documento::where('DOCU_ID', $idDocumento)->select('documento.*')->first();
        $tipoDocumento = TipoDocumento::where('TIPD_ID', $datosDocumento->TIPD_ID)->select('tipo_documento.*')->first();
        $datosEvaluacion = Evaluacion::where('EVAL_ID', $datosDocumento->EVAL_ID)->select('PROY_ID', 'EVAL_RESPUESTAADJUNTO', 'EVAL_FECHAAPROBACION','EVAL_MIGRADO','TIPR_ID')->first();
        $datosProyecto = Proyecto::where('PROY_ID' , $datosEvaluacion->PROY_ID)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();



        if(is_null($datosDocumento->DOCU_ADJUNTO)) {
            $urlDocumento = "https://seadec.ambiente.gob.sv/documento/noCargado";
        }else{

            $carpeta = 'PROYECTOS';
            if($datosDocumento->DOCU_MIGRADO==1){
                $urlDocumento = "http://seaweb.marn.gob.sv/pa_marn_docs/DOCUMENTOS/PROYECTOS" . $datosDocumento->DOCU_ADJUNTO;
            }else{

               // $urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$datosDocumento->DOCU_ADJUNTO", '+20 minutes');
               $urlDocumento = obtenerDocumentoBucketGoogle("$carpeta$datosDocumento->DOCU_ADJUNTO");
            }

        }



        return view('main.proyectos.detalle-tabs.documentos.visualizador-documentos', compact('datosEvaluacion','datosProyecto','datosTitular', 'urlDocumento','datosDocumento', 'tipoDocumento'));

    }

    public function obtenerDocumento($urlArchivo) {

        $nuevaUrl = strtr($urlArchivo, "-", "/");


     Log::info($urlArchivo);
     Log::info($nuevaUrl);

        $carpeta = 'PROYECTOS';

        $urlDocumento = Storage::disk('s3')->temporaryUrl( "$carpeta$nuevaUrl", '+20 minutes');

        return Redirect::to($urlDocumento);

    }



    ///CONEXION CON SISTEMA DE CORRESPONDENCIA INTERNA///

    public function getViewCorrespondenciaInterna($identificador = 0, $tipo = 0) {
       $empleados = $this->getEmpleadosCorrespondencia();
       $instituciones = $this->getInstitucionesCorrespondencia();
       $estructuras = $this->getEstructurasCorrespondencia();

       switch ($tipo) {

            case 1:
                $evaluacion = Evaluacion::where('EVAL_ID',$identificador)->select('PROY_ID')->first();
                $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID)->select('TITU_ID', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'PROY_NOMBRE')->first();
                $titular = Titulares::where('TITU_ID', $proyecto->TITU_ID)->select('titular.*')->first();

                $referencia = $proyecto->PROY_INICIALIDENTIFICADOR . $proyecto->PROY_IDENTIFICADOR ."-". $proyecto->PROY_ANIOIDENTIFICADOR;
                $nfa = $proyecto->PROY_IDENTIFICADOR ."-".$proyecto->PROY_ANIOIDENTIFICADOR;
                $asunto = "[Llenar este espacio con tipo de documento] "."PROYECTO " . $referencia." ". '"'.$proyecto->PROY_NOMBRE .'"';
                $representanteLegal = Titular_Datos::where('TITU_ID', $proyecto->TITU_ID)->where('TITDA_ID', 2)->select('TITD_NOMBRE', 'TITD_APELLIDO')->first();


                switch ($titular->TIPE_ID) {
                    case 1:
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular->TITU_NOMBRE;

                        break;

                    case 2 :

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 3:

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 4:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                    case 5 :
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;


                        break;

                    case 6:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                }

                break;

            case 2:
                $documento = Documento::where('DOCU_ID', $identificador)->select('EVAL_ID')->first();
                $evaluacion = Evaluacion::where('EVAL_ID', $documento->EVAL_ID)->select('PROY_ID')->first();
                $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID)->select('TITU_ID', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'PROY_NOMBRE')->first();
                $titular = Titulares::where('TITU_ID', $proyecto->TITU_ID)->select('titular.*')->first();

                $referencia = $proyecto->PROY_INICIALIDENTIFICADOR . $proyecto->PROY_IDENTIFICADOR ."-". $proyecto->PROY_ANIOIDENTIFICADOR;
                $nfa = $proyecto->PROY_IDENTIFICADOR ."-".$proyecto->PROY_ANIOIDENTIFICADOR;
                $asunto = "[Llenar este espacio con tipo de documento] "."PROYECTO " . $referencia." ". '"'.$proyecto->PROY_NOMBRE .'"';
                $representanteLegal = Titular_Datos::where('TITU_ID', $proyecto->TITU_ID)->where('TITDA_ID', 2)->select('TITD_NOMBRE', 'TITD_APELLIDO')->first();

                switch ($titular->TIPE_ID) {
                    case 1:
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular->TITU_NOMBRE;

                        break;

                    case 2 :

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 3:

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 4:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                    case 5 :
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;


                        break;

                    case 6:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                }

            break;

        case 3 :
                $observacion = Observacion::where('OBSE_ID', $identificador)->select('EVAL_ID')->first();
                $evaluacion = Evaluacion::where('EVAL_ID', $observacion->EVAL_ID)->select('PROY_ID')->first();
                $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID)->select('TITU_ID', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'PROY_NOMBRE')->first();
                $titular = Titulares::where('TITU_ID', $proyecto->TITU_ID)->select('titular.*')->first();

                $referencia = $proyecto->PROY_INICIALIDENTIFICADOR . $proyecto->PROY_IDENTIFICADOR ."-". $proyecto->PROY_ANIOIDENTIFICADOR;
                $nfa = $proyecto->PROY_IDENTIFICADOR ."-".$proyecto->PROY_ANIOIDENTIFICADOR;
                $asunto = "[Llenar este espacio con tipo de documento] "."PROYECTO " . $referencia." ". '"'.$proyecto->PROY_NOMBRE .'"';
                $representanteLegal = Titular_Datos::where('TITU_ID', $proyecto->TITU_ID)->where('TITDA_ID', 2)->select('TITD_NOMBRE' , 'TITD_APELLIDO')->first();

                switch ($titular->TIPE_ID) {
                    case 1:
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular->TITU_NOMBRE;

                        break;

                    case 2 :

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 3:

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 4:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                    case 5 :
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;


                        break;

                    case 6:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                }

        break;

        case 4 :
            $referencia = "[completar]";
            $nfa = "[completar]";
            $asunto = "[completar]";
            $representante = "[completar]";
            $cargo = "[completar]";

        break;


        case 5 :

                $solFianza = SolicitudFianza::where('SOLF_ID', $identificador)->select('EVAL_ID')->first();
                $evaluacion = Evaluacion::where('EVAL_ID', $solFianza->EVAL_ID)->select('PROY_ID')->first();
                $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID)->select('TITU_ID', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'PROY_NOMBRE')->first();
                $titular = Titulares::where('TITU_ID', $proyecto->TITU_ID)->select('titular.*')->first();

                $referencia = $proyecto->PROY_INICIALIDENTIFICADOR . $proyecto->PROY_IDENTIFICADOR ."-". $proyecto->PROY_ANIOIDENTIFICADOR;
                $nfa = $proyecto->PROY_IDENTIFICADOR ."-".$proyecto->PROY_ANIOIDENTIFICADOR;
                $asunto = "[Llenar este espacio con tipo de documento] "."PROYECTO " . $referencia." ". '"'.$proyecto->PROY_NOMBRE .'"';
                $representanteLegal = Titular_Datos::where('TITU_ID', $proyecto->TITU_ID)->where('TITDA_ID', 2)->select('TITD_NOMBRE' , 'TITD_APELLIDO')->first();

                switch ($titular->TIPE_ID) {
                    case 1:
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular->TITU_NOMBRE;

                        break;

                    case 2 :

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 3:

                        $representante = $titular->TITU_NOMBRE;
                        $cargo = "Titular"  ;

                        break;

                    case 4:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                    case 5 :
                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;


                        break;

                    case 6:

                        $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                        $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                        break;

                }


        break;


        case 6 :

            $consultaPublica = ConsultaPublica::where('CONP_ID', $identificador)->select('EVAL_ID')->first();
            $evaluacion = Evaluacion::where('EVAL_ID', $consultaPublica->EVAL_ID)->select('PROY_ID')->first();
            $proyecto = Proyecto::where('PROY_ID', $evaluacion->PROY_ID)->select('TITU_ID', 'PROY_INICIALIDENTIFICADOR', 'PROY_IDENTIFICADOR', 'PROY_ANIOIDENTIFICADOR', 'PROY_NOMBRE')->first();
            $titular = Titulares::where('TITU_ID', $proyecto->TITU_ID)->select('titular.*')->first();

            $referencia = $proyecto->PROY_INICIALIDENTIFICADOR . $proyecto->PROY_IDENTIFICADOR ."-". $proyecto->PROY_ANIOIDENTIFICADOR;
            $nfa = $proyecto->PROY_IDENTIFICADOR ."-".$proyecto->PROY_ANIOIDENTIFICADOR;
            $asunto = "[Llenar este espacio con tipo de documento] "."PROYECTO " . $referencia." ". '"'.$proyecto->PROY_NOMBRE .'"';
            $representanteLegal = Titular_Datos::where('TITU_ID', $proyecto->TITU_ID)->where('TITDA_ID', 2)->select('TITD_NOMBRE' , 'TITD_APELLIDO')->first();

            switch ($titular->TIPE_ID) {
                case 1:
                    $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                    $cargo = "Representante legal de " . $titular->TITU_NOMBRE;

                    break;

                case 2 :

                    $representante = $titular->TITU_NOMBRE;
                    $cargo = "Titular"  ;

                    break;

                case 3:

                    $representante = $titular->TITU_NOMBRE;
                    $cargo = "Titular"  ;

                    break;

                case 4:

                    $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                    $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                    break;

                case 5 :
                    $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                    $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;


                    break;

                case 6:

                    $representante = $representanteLegal->TITD_NOMBRE ." ".$representanteLegal->TITD_APELLIDO;
                    $cargo = "Representante legal de " . $titular-> TITU_NOMBRE;

                    break;

            }


    break;

    }


        return view('main.correspondencia_interna.modal-agregar', compact('empleados', 'instituciones','estructuras','identificador', 'tipo', 'representante', 'cargo', 'referencia', 'nfa', 'asunto'));

    }


    public function getTokenCorrespondencia() {

        $response = Http::post('https://apicorrespondencia.ambiente.gob.sv/api/token', [
            'username' => 'Dec',
            'password' => 'D3cM@rn',
        ]);

        return $response;

    }


    public function sendRequest($url, $token,$method, $data) {

        $user = Session::get("id_usuario");
        $codigoEmpleado = Usuario::where('USUA_ID', $user)->select('CODIGO_EMPLEADO')->first();


        switch($method) {

            case "GET" :
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $token,
                    ])->get($url, [

                    ]);

                    $content = $response->body();

                    $data = json_decode($content, true);

                    return $data;
                break;

            case "POST":
                    $peticionHttp = new Client();

                    if($data->cic == "") {
                        $data->cic = '';
                    }

                    if($data->reqjudicial == "") {
                        $data->reqjudicial = '';
                    }

                    if($data->referencia==""){
                        $data->referencia = '';
                    }

                    if($data->nfa == ""){
                        $data->nfa = '';
                    }


                    $respuesta = $peticionHttp->request('POST', $url, [
                        'headers' => ['Content-Type' => 'application/json','Authorization'=> "Bearer " . $token , 'accept' => 'text/plain'],
                        'json'=> [

                            'id_empleado' => $data->de,
                            'id_institucion' => $data->institucion,
                            'id_estructura_remitente' => $data->estructura,
                            'asunto' => $data->asunto,
                            'contenido' => $data->contenido,
                            'vistobuenos' => "",
                            'id_usuario' => $codigoEmpleado->CODIGO_EMPLEADO,
                            'receptor_oficio' => $data->para,
                            'cargo_receptor_oficio' => $data->cargo,
                            'referencia' => $data->referencia,
                            'nfa' => $data->nfa,
                            'cic' =>$data->cic,
                            'reqjudicial' => $data->reqjudicial
                        ]
                    ]
                   );

                   $estado = $respuesta->getStatusCode();

                   if($estado == '200') {
                        $resultado = $respuesta->getBody()->getContents();

                        if($data->referencia != "") {

                            $posicion = strrpos($resultado, '-', -strlen($resultado) + strrpos($resultado, '-') - 1);
                            $referencia =  '-' . $data->referencia;
                            $nuevaCadena = substr_replace($resultado, $referencia, $posicion, 0);


                            return $nuevaCadena;

                        }else{

                            return $resultado;
                        }

                   } else {

                        return 0;
                   }

                break;
        }

    }

    public function getEmpleadosCorrespondencia() {
        $url = "https://apicorrespondencia.ambiente.gob.sv/api/empleado/getEmpleadolist";
        $token = $this->getTokenCorrespondencia();

        $data = $this->sendRequest($url,$token, "GET","");

        return $data;
    }

    public function getEstructurasCorrespondencia() {

        $url = "https://apicorrespondencia.ambiente.gob.sv/api/empleado/getEstructuralist";
        $token = $this->getTokenCorrespondencia();

        $data = $this->sendRequest($url,$token, "GET", "");

        return $data;

    }

    public function getInstitucionesCorrespondencia() {
        $url = "https://apicorrespondencia.ambiente.gob.sv/api/empleado/getInstitucionlist";
        $token = $this->getTokenCorrespondencia();

        $data = $this->sendRequest($url,$token, "GET","");

        return $data;

    }


    public function saveCorrespondenciaOficio(Request $request) {

       // $idProyecto = Session::get('EvalActual')->PROY_ID;

        $url = "https://apicorrespondencia.ambiente.gob.sv/api/empleado/addCorrespondenciaOficio";
        $token = $this->getTokenCorrespondencia();
        $data = $this->sendRequest($url,$token, "POST", $request);

        if($data!= 0) {
                switch ($request->tipo) {

                        case 1:
                            $updateEvaluacion = Evaluacion::where('EVAL_ID', $request->identificador)->first();
                            $updateEvaluacion->COD_CORRESPONDENCIA = $data;
                            $updateEvaluacion->save();

                            break;

                        case 2:
                            $updateDocumento = Documento::where('DOCU_ID', $request->identificador)->first();
                            $updateDocumento->COD_CORRESPONDENCIA = $data;
                            $updateDocumento->save();

                            break;

                        case 3:
                            $updateObservacion = Observacion::where('OBSE_ID', $request->identificador)->first();
                            $updateObservacion->COD_CORRESPONDENCIA = $data;
                            $updateObservacion->save();

                            break;
                        case 4 :
                            $updateDocumentoVario = DocumentosVarios::where('DOCVAR_ID', $request->identificador)->first();
                            $updateDocumentoVario->COD_CORRESPONDENCIA = $data;
                            $updateDocumentoVario->save();

                            break;

                        case 5 :

                            $updateFianza = SolicitudFianza::where('SOLF_ID', $request->identificador)->first();
                            $updateFianza->COD_CORRESPONDENCIA = $data;
                            $updateFianza->save();

                            break;

                        case 6 :

                            $updateConsultaPublica = ConsultaPublica::where('CONP_ID', $request->identificador)->first();
                            $updateConsultaPublica->COD_CORRESPONDENCIA_CP = $data;
                            $updateConsultaPublica->save();

                            //PRUEBA CORRESPONDENCIA INTERNA CREANDO DOCUMENTOS AUTOMÁTICOS EN GOOGLE ///
                            // $nombreArchivo= "consulta_publica-". $updateConsultaPublica->CONP_ID;
                            // GoogleController::createGoogleFile("CONSULTA_PUBLICA",$nombreArchivo, 1, $idProyecto);

                            break;

                }

        }else {
            return $data;
        }

    }


     ///CONEXION CON SISTEMA DE CORRESPONDENCIA INTERNA///
public function filtrarPendientesAsignacion(Request $request){
    if($request->Tipo){
        Session::put('filtroPendienteAsignacion', true);
        Session::put('NoAsignado', false); // Desactiva el otro filtro si está activo
    }else{
        Session::put('filtroPendienteAsignacion', false);
    }
}


private function countPendientesAsignacion() {
    // Iniciamos la consulta base
    $query = Proyecto::where('ACTI_ID', 48);
        //->where('ACTI_ID', 48);

    // 1. Verificar que la Evaluación Activa también sea 48
    $query->whereExists(function($q) {
        $q->select(DB::raw(1))
          ->from('evaluacion')
          ->whereColumn('evaluacion.PROY_ID', 'proyecto.PROY_ID')
          ->where('evaluacion.EVAL_ACTIVO', 1)
          ->where('evaluacion.ACTI_ID', 48);
    });

    // 2. Verificar que falte el Evaluador Ambiental (1) O el Legal (2)
    $query->where(function($q) {
        $q->whereNotExists(function($subQuery) {
            $subQuery->select(DB::raw(1))
                ->from('tecnico_proyecto as tp')
                ->join('evaluacion as e', 'tp.EVAL_ID', '=', 'e.EVAL_ID')
                ->whereColumn('e.PROY_ID', 'proyecto.PROY_ID')
                ->where('e.EVAL_ACTIVO', 1)
                ->where('e.ACTI_ID', 48)
                ->where('tp.TIPA_ID', 1) // Ambiental
                ->where('tp.TECP_ACTIVO', 1);
        })
        ->orWhereNotExists(function($subQuery) {
            $subQuery->select(DB::raw(1))
                ->from('tecnico_proyecto as tp')
                ->join('evaluacion as e', 'tp.EVAL_ID', '=', 'e.EVAL_ID')
                ->whereColumn('e.PROY_ID', 'proyecto.PROY_ID')
                ->where('e.EVAL_ACTIVO', 1)
                ->where('e.ACTI_ID', 48)
                ->where('tp.TIPA_ID', 2) // Legal
                ->where('tp.TECP_ACTIVO', 1);
        });
    });

    // Si tu sistema filtra por Grupos o Perfiles en esta etapa, 
    // deberías replicar el Switch de GetProyectsByRol aquí también.
    // Por ahora, cuenta todos los que cumplen la condición lógica.

    return $query->count();
}


}










