<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarTipoTitular;
use App\Models\Tipo_Titular;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class tipotitularCont extends Controller
{
    /**
     * Display a listing of the resource..
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Tipo_Titular::orderBy('TIPT_ID', 'desc')->paginate(10)->withPath(route('tipo-titular.buscador'));
        return view('main.tipo-titular.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Tipo_Titular::where('TIPT_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('TIPT_ID', 'desc')
        ->paginate(10)->withPath(route('tipo-titular.buscador', [$palabra]));
        return view('main.tipo-titular.data-search', compact('data_req'));
     }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        if($request->Id == 0){
            $Info = new Tipo_Titular();
        }else{
            $Info = Tipo_Titular::find($request->Id);
        }

        return view('main.tipo-titular.crear', compact('Info','request'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(Request $request)
    {
        if($request->Id == 0){
            $dat = new Tipo_Titular();
        }else{
            $dat = Tipo_Titular::find($request->Id);
        }

        $dat->TIPT_NOMBRE = $request->TIPT_NOMBRE;
        $dat->TIPT_TIPO = $request->TIPT_TIPO;
        $dat->save();

        return view('main.tipo-titular.data', compact('dat'));
    }

    public function EliminarTipotitular(Request $request){
        Tipo_Titular::find($request->IdTipotitular)->delete();
    }

}
