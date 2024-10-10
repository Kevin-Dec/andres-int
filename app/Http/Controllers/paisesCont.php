<?php

namespace App\Http\Controllers;
use App\Http\Requests\ValidarPaises;
use App\Models\Paises;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class paisesCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Paises::orderBy('PAIS_ID', 'desc')
        ->paginate(10)->withPath(route('paises.buscador'));
        return view('main.paises.index', compact('data_req'));
    }

    public function buscador($palabra = '')
    {
        $data_req = Paises::where('PAIS_NOMBRE', 'LIKE','%'.$palabra.'%')
        ->orderBy('PAIS_ID', 'desc')
        ->paginate(10)->withPath(route('paises.buscador', [$palabra]));
        return view('main.paises.data-search', compact('data_req'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        if($request->Id == 0){
            $Info = new Paises();
        }else{
            $Info = Paises::find($request->Id);
        }

        return view('main.paises.crear', compact('Info','request'));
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
            $dat = new Paises();
        }else{
            $dat = Paises::find($request->Id);
        }

        $dat->PAIS_NOMBRE = $request->PAIS_NOMBRE;
        $dat->PAIS_ABREV = $request->PAIS_ABREV;
        $dat->PAIS_CODAREA = $request->PAIS_CODAREA;
        $dat->PAIS_ESTADO = $request->PAIS_ESTADO;
        $dat->save();

        return view('main.paises.data', compact('dat'));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function EliminarPais(Request $request)
    {
        Paises::find($request->IdPais)->delete();
    }

    public function vista(){
        $data_req = Paises::orderBy('PAIS_ID', 'desc')->paginate(50);
        return view('main.paises.data', compact('data_req'));
    }
}


//RESTAURACION DE SISTEMA
