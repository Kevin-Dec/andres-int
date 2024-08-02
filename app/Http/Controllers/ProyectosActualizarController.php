<?php

namespace App\Http\Controllers;

use App\Models\AsignacionTecnico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectosActualizarController extends Controller
{
    public function index(){

        $Datos = AsignacionTecnico::where('ACTIVO', 1)
        ->paginate(15)->withPath(route('proyectosactualizar.buscar'));
        return view('main.proyectos_actualizar.index', compact('Datos'));
    }


    public function ModalEditar(AsignacionTecnico $Info){
        return view('main.proyectos_actualizar.editar', compact('Info'));
    }

    public function EditInfo(Request $request){
        $Info = AsignacionTecnico::find($request->id);
        $Info->FECHA_ACTIVIDAD_SEGUN_SISTEMA = $request->FECHA_ACTIVIDAD_SEGUN_SISTEMA;
        $Info->SITUACION_ACTUAL = $request->SITUACION_ACTUAL;
        $Info->PROXIMO_PASO = $request->PROXIMO_PASO;
        $Info->FECHA_PROXIMO_PASO = $request->FECHA_PROXIMO_PASO;
        $Info->FECHA_PROGRAMA_VISITA = $request->FECHA_PROGRAMA_VISITA;
        $Info->COMENTARIOS = $request->COMENTARIOS;
        $Info->ACTIVO = $request->ACTIVO;

        $Info->save();
        DB::select('call InsertTraking(?)',[$request->id]);

        return route('cargatrabajo');

        return view('main.proyectos_actualizar.data', ['Datos' => [$Info]]);

    }

    public function BuscarInfo($id = ''){

    }


    public function Buscar($palabra = ''){
        $Datos = AsignacionTecnico::where('ACTIVO', 1);

        if($palabra){
            $Datos = $Datos->where(function($query) use ($palabra){
                $query->where('PROYECTO', 'like', "%$palabra%")
                ->orwhere('TITULAR', 'like', "%$palabra%")
                ->orwhere('SITUACION_ACTUAL', 'like', "%$palabra%")
                ->orwhere('ACTIVIDAD_SEGUN_SISTEMA', 'like', "%$palabra%");
            });
        }


        $Datos = $Datos->paginate(15)->withPath(route('proyectosactualizar.buscar', [$palabra]));
        return view('main.proyectos_actualizar.data', compact('Datos'));
    }

}
