<?php

namespace App\Http\Controllers;

use App\Exports\CargaTrabajoExport;
use App\Models\DatosSeaIntegrado;
use App\Models\Institucion;
use Illuminate\Http\Request;
use Excel;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class CargaTrabajoController extends Controller
{
    public function Index(){
        // $Info = DatosSeaIntegrado::where('TECNICO_ACTIVO', 1)
        $Info = DatosSeaIntegrado::where('TECNICO_ACTIVO', 1)->
        where('ESTADO_GENERAL', 'En proceso de evaluación')->paginate(20)->withPath(route('cargatrabajo.buscar'));
        $palabra = '';
        return view('main.carga-trabajo.index', compact('Info', 'palabra'));
    }

    public function ExportarExcel($palabra = ''){
        return Excel::download(new CargaTrabajoExport($palabra), 'carga-trabajo.xlsx');
    }

    public function ExportarWord($palabra = ''){
        $Info = DatosSeaIntegrado::where('TECNICO_ACTIVO', 1)
        ->where('ESTADO_GENERAL', 'En proceso de evaluación');

        if($palabra){

            $Info = $Info->where(function($query) use ($palabra){
                $query->where('PROYECTO', 'like', "%$palabra%")
                ->orwhere('TITULAR', 'like', "%$palabra%")
                ->orwhere('TECNICO', 'like', "%$palabra%")
                ->orwhere('IDENTIFICADOR', $palabra);
            });

        }

        $Info = $Info->get();
        $vistaPdf = 'main.carga-trabajo.view-word';

        return view('main.print.index', compact('Info', 'vistaPdf'));
    }

    public function Buscar($palabra = ''){
        $Info = DatosSeaIntegrado::where('TECNICO_ACTIVO', 1);

        if($palabra){

            $Info->where('PROYECTO', 'like', "%$palabra%")
            ->orwhere('TITULAR', 'like', "%$palabra%")
            ->orwhere('TECNICO', 'like', "%$palabra%")
            ->orwhere('IDENTIFICADOR', $palabra);
        }

        $Info = $Info->paginate(20)->withPath(route('cargatrabajo.buscar', [$palabra]));
        $showbtn = true;

        return view('main.carga-trabajo.data', compact('Info', 'palabra', 'showbtn'));
    }

    public function EditData(Request $request){

        $Info = DatosSeaIntegrado::find($request->id);
        $Info->COMENTARIOS = $request->Comentario;
        $Info->PRDX2 = $request->prdx;
        $Info->INSTITUCION_INTERESADA = $request->Instituciones;
        $Info->save();

        return view('main.carga-trabajo.data', ['Info' => [$Info], 'showbtn' => true]);
    }

    public function Modal(DatosSeaIntegrado $Info){

        $Instituciones = Institucion::all();
        return view('main.carga-trabajo.modal', compact('Instituciones', 'Info'));
    }

}
