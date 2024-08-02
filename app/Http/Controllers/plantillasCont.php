<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarPlantillas;
use App\Models\Plantillas;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class plantillasCont extends Controller
{
    public function index()
    {
        $data_req = Plantillas::paginate(50)->withPath(route('plantillas.buscador'));
        return view('main.plantillas_correo.index', compact('data_req'));
    }

    public function buscador($palabra = '')
    {
        $data_req = Plantillas::where('FORC_NOMBRE', 'LIKE','%'.$palabra.'%')
        ->orderBy('FORC_ID', 'desc')->paginate(50)->withPath(route('plantillas.buscador', [$palabra]));
        return view('main.plantillas_correo.data', compact('data_req'));
    }

    public function crear(Request $request)
    {
        $Info = $request->Id == 0 ? new Plantillas() : Plantillas::find($request->Id);
        return view('main.plantillas_correo.crear', compact('Info', 'request'));
    }

    public function guardar(Request $request)
    {
        try {

            $dat = $request->Id == 0 ? new Plantillas() : Plantillas::find($request->Id);
            $dat->FORC_NOMBRE = $request->FORC_NOMBRE;
            $dat->FORC_ASUNTO = $request->FORC_ASUNTO;
            $dat->FORC_DESCRIPCION = $request->FORC_DESCRIPCION;
            $dat->FORC_PARAMETROS = $request->FORC_PARAMETROS;
            $dat->FORC_FORMATO = $request->FORC_FORMATO;
            $dat->FORC_ACTIVO = $request->FORC_ACTIVO;
            $dat->save();
            return view('main.plantillas_correo.item', compact('dat'));

        } catch (\Throwable $th) {
            return response()->json(['mensaje' => 'err']);
        }

    }
}
