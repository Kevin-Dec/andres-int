<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pregunta_Opcion;
use App\Models\Categorizacion;
use App\Models\Pregunta;
use App\Models\Pregunta_Categorizacion;


class PreguntasOpcionController extends Controller
{    //
    public function crear($id)
    {
        $datos = [
            'accion' => 'guardar'
        ];
        $PREG_ID = $id;
        return view('main.preguntas-opcion.formulario', compact('datos','PREG_ID'));
    }

    public function editar($id)
    {
        $pregunta_opcion = Pregunta_Opcion::find($id);
        $PREG_ID = $pregunta_opcion->PREG_ID;

        $datos = [
            'accion'    => 'actualizar',
            'info'      => $pregunta_opcion
        ];
        return view('main.preguntas-opcion.formulario', compact('datos','PREG_ID', 'pregunta_opcion'));

    }


    public function guardar(Request $request){
        $request->validate([
            'OPCI_NOMBRE' => 'required'
        ]);
        $preOpcion = new Pregunta_Opcion();
        $preOpcion->PREG_ID = $request->PREG_ID;
        $preOpcion->OPCI_NOMBRE = $request->OPCI_NOMBRE;
        $preOpcion->PREO_ACTIVO = 1;
        $preOpcion->save();

        $lstPreguntaOpcion = Pregunta_Opcion::where('pregunta_opcion.PREG_ID', $request->PREG_ID)
        ->join('pregunta', 'pregunta_opcion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->select('pregunta_opcion.*', 'pregunta.PREG_NOMBRE')->get();

        //SELECt po.*, p.PREG_NOMBRE from pregunta_opcion po, pregunta p WHERE  po.PREG_ID = p.PREG_ID and  po.PREG_ID =
        //pregunta categorizacion
        $lstPreguntaCategorizacion = Pregunta_Categorizacion::where('pregunta_categorizacion.PREG_ID', $request->PREG_ID)
        ->join('pregunta', 'pregunta_categorizacion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->join('sector', 'sector.SECT_ID', '=', 'pregunta_categorizacion.SECT_ID')
        ->join('categorizacion', 'categorizacion.CATE_ID', '=', 'pregunta_categorizacion.CATE_ID')
        ->leftJoin('pregunta_opcion', 'pregunta_opcion.PREG_ID', '=', 'pregunta_categorizacion.PREG_ID')
        ->select('pregunta_categorizacion.*', 'sector.SECT_NOMBRE', 'pregunta.PREG_NOMBRE', 'categorizacion.CATE_NOMBRE', 'pregunta_opcion.OPCI_NOMBRE')
        ->orderBy('pregunta_categorizacion.PREC_ID')->get();

        $pregunta = Pregunta::find($request->PREG_ID);

        $datos = [
            'opciones' => $lstPreguntaOpcion,
            'categorizaciones' => $lstPreguntaCategorizacion,
            'accion'   => 'actualizar',
            'PREG_ID' => $request->PREG_ID,
            'pregunta' => $pregunta,
        ];

        return view('main.preguntas.configuracion', compact('datos'));




        // $lstPreguntaOpcion = Pregunta_Opcion::where('pregunta_opcion.PREG_ID', $request->PREG_ID)
        // ->join('pregunta', 'pregunta_opcion.PREG_ID', '=', 'pregunta.PREG_ID')
        // ->select('pregunta_opcion.*', 'pregunta.PREG_NOMBRE')
        // ->orderBy('pregunta_opcion.PREO_ID')->get();

        // //pregunta categorizacion
        // $lstPreguntaCategorizacion = Pregunta_Categorizacion::where('pregunta_categorizacion.PREG_ID', $request->PREG_ID)
        // ->join('pregunta', 'pregunta_categorizacion.PREG_ID', '=', 'pregunta.PREG_ID')
        // ->join('sector', 'sector.SECT_ID', '=', 'pregunta_categorizacion.SECT_ID')
        // ->join('categorizacion', 'categorizacion.CATE_ID', '=', 'pregunta_categorizacion.CATE_ID')
        // ->leftJoin('pregunta_opcion', 'pregunta_opcion.PREG_ID', '=', 'pregunta_categorizacion.PREG_ID')
        // ->select('pregunta_categorizacion.*', 'sector.SECT_NOMBRE', 'pregunta.PREG_NOMBRE', 'categorizacion.CATE_NOMBRE', 'pregunta_opcion.OPCI_NOMBRE')
        // ->orderBy('pregunta_categorizacion.PREC_ID')->get();

        // $pregunta = Pregunta::find($request->PREG_ID);

        // $datos = [
        //     'opciones' => $lstPreguntaOpcion,
        //     'categorizaciones' => $lstPreguntaCategorizacion,
        //     'accion'   => 'actualizar',
        //     'PREG_ID' => $request->PREG_ID,
        //     'pregunta' => $pregunta,
        // ];

        // return view('main.preguntas.configuracion', compact('datos'));

    }

    public function actualizar(Request $request){

        $request->validate([
            'OPCI_NOMBRE' => 'required'
        ]);

        $preOpcion = Pregunta_Opcion::find($request->PREO_ID);
        $preOpcion->PREG_ID = $request->PREG_ID;
        $preOpcion->OPCI_NOMBRE = $request->OPCI_NOMBRE;
        $preOpcion->PREO_ACTIVO = $request->PREO_ACTIVO;
        $preOpcion->save();

        $lstPreguntaOpcion = Pregunta_Opcion::where('pregunta_opcion.PREG_ID', $request->PREG_ID)
        ->join('pregunta', 'pregunta_opcion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->select('pregunta_opcion.*', 'pregunta.PREG_NOMBRE')
        ->orderBy('pregunta_opcion.PREO_ID')->get();

        //pregunta categorizacion
        $lstPreguntaCategorizacion = Pregunta_Categorizacion::where('pregunta_categorizacion.PREG_ID', $request->PREG_ID)
        ->join('pregunta', 'pregunta_categorizacion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->join('sector', 'sector.SECT_ID', '=', 'pregunta_categorizacion.SECT_ID')
        ->join('categorizacion', 'categorizacion.CATE_ID', '=', 'pregunta_categorizacion.CATE_ID')
        ->leftJoin('pregunta_opcion', 'pregunta_opcion.PREG_ID', '=', 'pregunta_categorizacion.PREG_ID')
        ->select('pregunta_categorizacion.*', 'sector.SECT_NOMBRE', 'pregunta.PREG_NOMBRE', 'categorizacion.CATE_NOMBRE', 'pregunta_opcion.OPCI_NOMBRE')
        ->orderBy('pregunta_categorizacion.PREC_ID')->get();

        $datos = [
            'opciones' => $lstPreguntaOpcion,
            'categorizaciones' => $lstPreguntaCategorizacion,
            'accion'   => 'actualizar'
        ];

        return view('main.preguntas.configuracion', compact('datos'));

    }
}
