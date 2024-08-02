<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarTecnicos;
use App\Models\Grupo_Evaluador;
use App\Models\Tecnicos;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class tecnicoCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Tecnicos::join('grupo_evaluador', 'tecnico.GRUE_ID', 'grupo_evaluador.GRUE_ID')
        ->leftjoin('usuario as u', 'u.usua_id', 'supe_id')->leftjoin('usuario as u1', 'u1.usua_id', 'ABOA_ID')
        ->select('tecnico.*', 'u.usua_nombre as supervisor', 'u1.usua_nombre as abogado')
        ->where('GRUE_ACTIVO', 1)->select('tecnico.*','GRUE_NOMBRE')->orderBy('TECN_ID', 'desc')->paginate(10)->withPath(route('tecnicos.buscador'));
        return view('main.tecnicos.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Tecnicos::with('usuarios')->where('TECN_ALIAS', 'LIKE','%'.$query.'%')
        ->leftjoin('usuario as u', 'u.usua_id', 'supe_id')->leftjoin('usuario as u1', 'u1.usua_id', 'ABOA_ID')
        ->select('tecnico.*', 'u.usua_nombre as supervisor', 'u1.usua_nombre as abogado')->orderBy('TECN_ID', 'desc')
        ->paginate(10)->withPath(route('tecnicos.buscador', [$palabra]));
        return view('main.tecnicos.data-search', compact('data_req'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        if($request->Id == 0){
            $Info = new Tecnicos();
        }else{
            $Info = Tecnicos::where('tecn_id', $request->Id)->leftjoin('usuario as u', 'u.usua_id', 'tecnico.usua_id')->first();
        }

        $Grupos = Grupo_Evaluador::where('GRUE_ACTIVO', 1)->select('GRUE_ID','GRUE_NOMBRE')->get();

        $Coordinadores = Usuario::join('tecnico as t', 't.usua_id', 'usuario.usua_id')
        ->where('tecn_activo', 1)->where('rol_id', 3)->get();

        $Abogados = Usuario::join('tecnico as t', 't.usua_id', 'usuario.usua_id')
        ->where('tecn_activo', 1)->where('rol_id', 13)->get();

        $data_req = Usuario::paginate(50)->withPath(route('usuario.buscador', [1, '']));

        return view('main.tecnicos.crear', compact('Info','request', 'Grupos', 'Coordinadores', 'Abogados', 'data_req'));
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
            $dat = new Tecnicos();
        }else{
            $dat = Tecnicos::find($request->Id);

            // $dat = Tecnicos::where('TECN_ID', $request->Id)->select('*', DB::raw('(select g.GRUE_NOMBRE from grupo_evaluador g where g.GRUE_ID = tecnico.GRUE_ID) as GruposEval'))->first();
        }

        $dat->TECN_ALIAS = $request->TECN_ALIAS;
        $dat->USUA_ID = $request->USUA_ID;
        $dat->SUPE_ID = $request->SUPE_ID;
        $dat->GRUE_ID = $request->GRUE_ID;
        $dat->ABOA_ID = $request->ABOA_ID;
        $dat->TECN_SUPERVISOR = $request->TECN_SUPERVISOR;
        $dat->TECN_SUPERVISORCATEGORIA = $request->TECN_SUPERVISORCATEGORIA;
        $dat->TECN_ACTIVO = $request->TECN_ACTIVO;
        $dat->save();

        return view('main.tecnicos.data', compact('dat'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function refrescar(Request $request)
    {
        return $this->vista();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editar(Request $request, $id)
    {
        $datos = [
            'info' => Tecnicos::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        $Grupos = Grupo_Evaluador::where('GRUE_ACTIVO', 1)->select('GRUE_ID','GRUE_NOMBRE')->get();
        return view('main.tecnicos.crear', compact('datos', 'Grupos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarTecnicos $request, $id)
    {
        Tecnicos::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function EliminarTecnico(Request $request)
    {
        Tecnicos::where('tecn_id', $request->IdTecnico)->update(['tecn_activo' => 0]);
        $tecnico = Tecnicos::join('grupo_evaluador', 'tecnico.GRUE_ID', 'grupo_evaluador.GRUE_ID')
        ->where('tecn_id', $request->IdTecnico)->first();
        return view('main.tecnicos.data', ['dat' => $tecnico]);
    }

    public function vista(){
        $data_req = Tecnicos::with('usuarios')->orderBy('TECN_ALIAS', 'desc')->paginate(50);
        return view('main.tecnicos.data', compact('data_req'));
    }
}
