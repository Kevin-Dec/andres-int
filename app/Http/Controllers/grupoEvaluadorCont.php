<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarGrupoEvaluador;
use App\Models\Grupo_Evaluador;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class grupoEvaluadorCont extends Controller
{
    public function index()
    {
        $data_req = Grupo_Evaluador::orderBy('GRUE_ID','desc')->paginate(10)->withPath(route('grupo_evaluador.buscador'));
        return view('main.grupo_evaluador.index', compact('data_req'));
    }

    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Grupo_Evaluador::where('GRUE_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('GRUE_NOMBRE')
        ->paginate(10)->withPath(route('grupo_evaluador.buscador', [$palabra]));
        return view('main.grupo_evaluador.data-search', compact('data_req'));

    }

    public function guardar(Request $request)
    {
        if($request->Id == 0){
            $dat = new Grupo_Evaluador();
        }else{
            $dat = Grupo_Evaluador::find($request->Id);
        }

        $dat->GRUE_NOMBRE = $request->GRUE_NOMBRE;
        $dat->GRUE_ACTIVO = $request->GRUE_ACTIVO;
        $dat->save();

        return view('main.grupo_evaluador.data', compact('dat'));
    }

    public function refrescar(Request $request)
    {
        return $this->vista();
    }

    public function ShowModal(Request $request)
    {
        if($request->Id == 0){
            $Info = new Grupo_Evaluador();
        }else{
            $Info = Grupo_Evaluador::find($request->Id);
        }

        return view('main.grupo_evaluador.crear', compact('Info','request'));
    }

    public function actualizar(Request $request, $id)
    {
        Grupo_Evaluador::findOrFail($id)->update($request->validated());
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
            'info' => Grupo_Evaluador::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.grupo_evaluador.crear', compact('datos'));
    }

    public function EliminarGrupo(Request $request){
        DB::delete('delete from grupo_evaluador where GRUE_ID = ?', [$request->IdGrupo]);
        return " ";
    }

    public function vista(){
        $data_req = Grupo_Evaluador::orderBy('GRUE_ID', 'desc')->paginate(50);
        return view('main.grupo_evaluador.data', compact('data_req'));
    }
}
