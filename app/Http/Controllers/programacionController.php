<?php

namespace App\Http\Controllers;

use App\Models\Grupo_Evaluador;
use App\Models\Proyecto;
use App\Models\Tecnicos;
use App\Models\TipoAsignacion;
use App\Models\TecnicoProyecto;
use App\Models\actividadProgramacion;
use App\Models\programacionActividadesTecnicos;
use App\Models\estadoProgramacion;
use App\Exports\Programacion;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;

class programacionController extends Controller{

    public function index(){
        $actividades = actividadProgramacion::all();
        $estadosProgramaciones = estadoProgramacion::all();
        $gruposEvaluadores = Grupo_Evaluador::where('GRUE_ACTIVO',1)->get();
        $data_req = $this->GetRegistros();
        $data_req = $data_req->paginate(10)->withPath(route('programacion.buscador'));
        return view('main.programacion.index',compact('data_req','actividades','estadosProgramaciones','gruposEvaluadores'));
    }

    public function exportExcel($actividadProgramacion = 0,$fechaInicio = 0, $fechaFin = 0, $estadoProgramacion = 0,$grupoEvaluador = 0 ,$palabra = ''){
        $data_req = $this->GetRegistros();
        $query = $palabra;

        if($actividadProgramacion > 0){
            $data_req = $data_req->where('actividad_programacion.ID_ACTIVIDAD_PRO', $actividadProgramacion);
        }

        if(str_contains($fechaInicio, '-') ){
            $data_req = $data_req->where('programacion_actividades_tecnicos.FECHA_INICIO','>=',$fechaInicio);

        }


        if(str_contains($fechaFin, '-') ){
            $data_req = $data_req->where('programacion_actividades_tecnicos.FECHA_FIN','<=',$fechaFin);

        }

        if($estadoProgramacion > 0){
            $data_req = $data_req->where('estado_programacion.ID_ESTADO_PROG', $estadoProgramacion);
        }

        if($grupoEvaluador > 0){
            $data_req = $data_req->where('programacion_actividades_tecnicos.GRUE_ID', $grupoEvaluador);
        }


         if($palabra){
            $data_req = $data_req->where(function($consulta) use ($query){
                $consulta->where('grupo_evaluador.GRUE_NOMBRE', 'LIKE','%'.$query.'%');
                $consulta->orwhere('tecnico.TECN_ALIAS', 'LIKE','%'.$query.'%');
            });
        }

        $headers = array(
            'Content-Disposition' => 'attachment; filename=programaciones.xlsx',
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
         );

        return Excel::download(new Programacion($data_req),'programaciones.xlsx');

    }

    public function buscador($actividadProgramacion = 0,$fechaInicio = 0, $fechaFin = 0, $estadoProgramacion = 0,$grupoEvaluador = 0 ,$palabra = ''){
        $query = $palabra;
        $data_req = $this->GetRegistros();

        if($actividadProgramacion > 0){
            $data_req = $data_req->where('actividad_programacion.ID_ACTIVIDAD_PRO', $actividadProgramacion);

        }

        if(str_contains($fechaInicio, '-') ){
            $data_req = $data_req->where('programacion_actividades_tecnicos.FECHA_INICIO','>=',$fechaInicio);

        }


        if(str_contains($fechaFin, '-') ){
            $data_req = $data_req->where('programacion_actividades_tecnicos.FECHA_FIN','<=',$fechaFin);

        }

        if($estadoProgramacion > 0){
            $data_req = $data_req->where('estado_programacion.ID_ESTADO_PROG', $estadoProgramacion);

        }

        if($grupoEvaluador > 0){
            $data_req = $data_req->where('programacion_actividades_tecnicos.GRUE_ID', $grupoEvaluador);
        }


         if($palabra){
            $data_req = $data_req->where(function($consulta) use ($query){
                $consulta->where('grupo_evaluador.GRUE_NOMBRE', 'LIKE','%'.$query.'%');
                $consulta->orwhere('tecnico.TECN_ALIAS', 'LIKE','%'.$query.'%');
            });
        }


        $data_req = $data_req->paginate(10)->withPath(route('programacion.buscador', [$actividadProgramacion, $fechaInicio,$fechaFin, $estadoProgramacion,$grupoEvaluador,$palabra]));


        return view('main.programacion.data', compact('data_req'));
    }

    public function GetRegistros(){

       return programacionActividadesTecnicos::join('grupo_evaluador', 'grupo_evaluador.GRUE_ID', 'programacion_actividades_tecnicos.GRUE_ID')
        ->join('tecnico','tecnico.TECN_ID','programacion_actividades_tecnicos.TECN_ID')
        ->join('proyecto', 'proyecto.PROY_ID', 'programacion_actividades_tecnicos.PROY_ID')
        ->join('actividad_programacion','actividad_programacion.ID_ACTIVIDAD_PRO','programacion_actividades_tecnicos.ID_ACTIVIDAD_PRO')
        ->join('estado_programacion', 'estado_programacion.ID_ESTADO_PROG','programacion_actividades_tecnicos.ID_ESTADO_PROG')
        ->orderBy('programacion_actividades_tecnicos.ID_PROGRAMACION_TECNICO')
        ->select('programacion_actividades_tecnicos.ID_PROGRAMACION_TECNICO','grupo_evaluador.GRUE_NOMBRE','tecnico.TECN_ALIAS','proyecto.PROY_ID','proyecto.PROY_INICIALIDENTIFICADOR','proyecto.PROY_IDENTIFICADOR','proyecto.PROY_ANIOIDENTIFICADOR','proyecto.PROY_NOMBRE','actividad_programacion.ACTIVIDAD','programacion_actividades_tecnicos.FECHA_INICIO','programacion_actividades_tecnicos.FECHA_FIN','programacion_actividades_tecnicos.NOTAS','programacion_actividades_tecnicos.ID_ESTADO_PROG','estado_programacion.ESTADO','programacion_actividades_tecnicos.ELABORADO');

    }

    public function crear(){
        $grupos = Grupo_Evaluador::where('GRUE_ACTIVO', '1')->get();
        $tecnicos = Tecnicos::where('GRUE_ID', (sizeof($grupos)) > 0 ? $grupos[0]->GRUE_ID : 0)->where('TECN_ACTIVO','1')->get();
        //$proyectos = Proyecto::all();
        $actividades = actividadProgramacion::all();
        $tipoAsignacion = TipoAsignacion::where('TIPA_ESTADO', '1')->get();
        $datos = [
            'grupos' => $grupos,
            'tecnicos' => $tecnicos,
            'tipoAsignacion' => $tipoAsignacion,
            'actividades'=> $actividades
        ];
        return view('main.programacion.agregar', compact('datos'));

    }

    public function proyectosPorTecnico($idTecnico){

        $proyectos = TecnicoProyecto::where('TECN_ID',$idTecnico)->where('actividad.ESTG_ID',1)->where('TECP_ACTIVO',1)->whereIn('tecnico_proyecto.TIPA_ID',[1,2,10,11])
            ->join('evaluacion','evaluacion.EVAL_ID', 'tecnico_proyecto.EVAL_ID')
            ->join('proyecto','proyecto.PROY_ID','evaluacion.PROY_ID')
            ->join('actividad','actividad.ACTI_ID','evaluacion.ACTI_ID')
            ->join('estado_general','estado_general.ESTG_ID','actividad.ESTG_ID')
        ->select('tecnico_proyecto.TECN_ID','tecnico_proyecto.EVAL_ID','proyecto.PROY_ID','proyecto.PROY_INICIALIDENTIFICADOR','proyecto.PROY_IDENTIFICADOR','proyecto.PROY_NOMBRE','proyecto.PROY_ANIOIDENTIFICADOR','actividad.ACTI_ID','actividad.ESTG_ID','estado_general.ESTG_ID')
        ->distinct()
        ->get();
        return json_encode($proyectos);

    }


    public function guardarProgramacion(Request $request){
        $usuarioCreacion = Session::get('id_usuario');

        $programacionActividad = new programacionActividadesTecnicos();

        $programacionActividad->GRUE_ID = $request->GRUE_ID;
        $programacionActividad->TECN_ID= $request->TECN_ID;
        $programacionActividad->PROY_ID= $request->PROY_ID;
        $programacionActividad->ID_ACTIVIDAD_PRO= $request->ACTI_PRO;
        $programacionActividad->FECHA_INICIO= $request->fechaInicioActividad;
        $programacionActividad->FECHA_FIN= $request->fechaFinActividad;
        $programacionActividad->USUA_CREACION = $usuarioCreacion;
        //$programacionActividad->NOTAS=$request ->NOTA_PROG;
        $programacionActividad->save();

    }


    public function evaluacionProgramacion(Request $request){
        $programacionEvaluacion =  programacionActividadesTecnicos::where('ID_PROGRAMACION_TECNICO',$request->idProgramacionTecnico)->first();

        $programacionEvaluacion->ID_ESTADO_PROG = $request->estadoProgramacion;
        $programacionEvaluacion->ELABORADO = 1;
        $programacionEvaluacion->NOTAS= $request->observaciones;
        $programacionEvaluacion->save();

    }


    public function modalEvaluacion($idProgramacion){


        $estados = estadoProgramacion::all();
        return view('main.programacion.evaluacion', compact('estados','idProgramacion'));

    }


    public function modalActividad(){
        return view('main.programacion.agregarActividad');
    }


    public function agregarActividad(Request $request){

        $actividadProgramacion = new actividadProgramacion();

        $actividadProgramacion->ACTIVIDAD = strtoupper($request->nombreActividad);
        $actividadProgramacion->OBSERVACIONES = $request->notaActividad;
        $actividadProgramacion->save();


    }


}
