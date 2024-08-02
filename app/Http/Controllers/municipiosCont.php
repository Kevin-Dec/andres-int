<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarMunicipios;
use App\Models\Departamentos;
use App\Models\Municipios;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class municipiosCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Municipios::with('departamentos')->orderBy('MUNI_ID', 'desc')
        ->paginate(50)->withPath(route('municipios.buscador'));
        return view('main.municipios.index', compact('data_req'));

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Municipios::with('departamentos')->where('MUNI_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('MUNI_ID', 'desc')
        ->paginate(50)->withPath(route('municipios.buscador',[$palabra]));
        return view('main.municipios.data-search', compact('data_req'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        if($request->Id == 0){
            $Info = new Municipios();
        }else{
            $Info = Municipios::find($request->Id);
        }
        $departamentos = Departamentos::get();
        return view('main.municipios.crear', compact('Info','request', 'departamentos'));
    }

    public function guardar(Request $request)
    {
        if($request->Id == 0){
            $dat = new Municipios();
        }else{
            $dat = Municipios::find($request->Id);
        }

        $dat->MUNI_NOMBRE = $request->MUNI_NOMBRE;
        $dat->DEPA_ID = $request->DEPA_ID;
        $dat->MUNI_ESTADO = $request->MUNI_ESTADO;
        $dat->save();

        return view('main.municipios.data', compact('dat'));
    }

    public function EliminarMunicipio(Request $request)
    {
        Municipios::find($request->IdMunicipio)->delete();
    }

    public function vista(){
        $data_req = Municipios::with('departamentos')->orderBy('MUNI_ID', 'desc')->paginate(50);
        return view('main.municipios.data', compact('data_req'));
    }
}
