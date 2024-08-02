<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarDepartamentos;
use App\Models\Departamentos;
use App\Models\Paises;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class departamentosCont extends Controller
{
    private $num_pages = 10;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Departamentos::with('paises')->orderBy('DEPA_ID', 'desc')->paginate(10)
        ->withPath(route('departamentos.buscador'));
        return view('main.departamentos.index', compact('data_req'));
    }

    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Departamentos::with('paises')->where('DEPA_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('DEPA_ID', 'desc')
        ->paginate($this->num_pages)->withPath(route('departamentos.buscador', [$palabra]));
        return view('main.departamentos.data-search', compact('data_req'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        if($request->Id == 0){
            $Info = new Departamentos();
        }else{
            $Info = Departamentos::find($request->Id);
        }
        $paises = Paises::get();
        return view('main.departamentos.crear', compact('Info','request', 'paises'));
    }

    public function guardar(Request $request)
    {
        if($request->Id == 0){
            $dat = new Departamentos();
        }else{
            $dat = Departamentos::find($request->Id);
        }

        $dat->DEPA_NOMBRE = $request->DEPA_NOMBRE;
        $dat->PAIS_ID = $request->PAIS_ID;
        $dat->DEPA_REGION = $request->DEPA_REGION;
        $dat->DEPA_ESTADO = $request->DEPA_ESTADO;
        $dat->save();

        return view('main.departamentos.data', compact('dat'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function EliminarDepartamento(Request $request)
    {
        Departamentos::find($request->IdDepartamento)->delete();
    }

    public function vista(){
        $departamentos = Departamentos::with('paises')->orderBy('DEPA_ID', 'desc')->paginate($this->num_pages);
        return view('main.departamentos.data', compact('departamentos'));
    }
}
