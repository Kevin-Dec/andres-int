<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorizacion;
use App\Models\Pregunta;
use App\Models\Pregunta_Categorizacion;
use App\Models\Pregunta_Opcion;

class PreguntasCategorizacionController extends Controller
{
    //
    public function crear($id)
    {
        $datos = [
            'accion' => 'guardar'
        ];
        $lstCategorizacion = Categorizacion::get();
        $pregunta = Pregunta::find($id);
        $PREG_ID = $id;
        $SECT_ID  = $pregunta->SECT_ID;
        return view('main.preguntas-categorizacion.formulario', compact('datos','lstCategorizacion', 'PREG_ID', 'SECT_ID'));
    }

    public function editar($id)
    {
        $lstCategorizacion = Categorizacion::get();
        $pregunta_categorizacion = Pregunta_Categorizacion::find($id);
        $PREG_ID = $pregunta_categorizacion->PREG_ID;
        $SECT_ID  = $pregunta_categorizacion->SECT_ID;

        $datos = [
            'accion'    => 'actualizar',
            'info'      => $pregunta_categorizacion
        ];
        return view('main.preguntas-categorizacion.formulario', compact('datos','lstCategorizacion', 'PREG_ID', 'SECT_ID', 'pregunta_categorizacion'));

    }


    public function guardar(Request $request){

        $request->validate([
             'CATE_ID' => 'required',
            'PREC_VI' => 'required',
            'PREC_VF' => 'required',
            'PREC_PONDERACION' => 'required'
        ]);

        $preCategorizacion = new Pregunta_Categorizacion();
        $preCategorizacion->PREG_ID = $request->PREG_ID;
        $preCategorizacion->SECT_ID = $request->SECT_ID;
        $preCategorizacion->PREO_ID = $request->PREO_ID;
        $preCategorizacion->CATE_ID = $request->CATE_ID;
        $preCategorizacion->PREC_VI = $request->PREC_VI;
        $preCategorizacion->PREC_VF = $request->PREC_VF;
        $preCategorizacion->PREC_PONDERACION = $request->PREC_PONDERACION;
        $preCategorizacion->save();

        //return redirect()->route('preguntas.configuracion', $preCategorizacion->PREG_ID);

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
            'pregunta' => $pregunta
        ];

        return view('main.preguntas.configuracion', compact('datos'));

    }

    public function actualizar(Request $request){

        $request->validate([
            'CATE_ID' => 'required',
            'PREC_VI' => 'required',
            'PREC_VF' => 'required',
            'PREC_PONDERACION' => 'required'
        ]);

        $preCategorizacion = Pregunta_Categorizacion::find($request->PREC_ID);
        $preCategorizacion->PREG_ID = $request->PREG_ID;
        $preCategorizacion->SECT_ID = $request->SECT_ID;
        $preCategorizacion->PREO_ID = $request->PREO_ID;
        $preCategorizacion->CATE_ID = $request->CATE_ID;
        $preCategorizacion->PREC_VI = $request->PREC_VI;
        $preCategorizacion->PREC_VF = $request->PREC_VF;
        $preCategorizacion->PREC_PONDERACION = $request->PREC_PONDERACION;
        $preCategorizacion->save();

        //return redirect()->route('preguntas.configuracion', $preCategorizacion->PREG_ID);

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
            'pregunta' => $pregunta
        ];

        return view('main.preguntas.configuracion', compact('datos'));

    }
}
