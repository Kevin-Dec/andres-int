<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarRecursos;
use App\Models\Modulos;
use App\Models\Recursos;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class recursosCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Recursos::orderBy('RECU_ID', 'desc')->paginate(50);
        return view('main.recursos.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Recursos::where('RECU_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('RECU_ID', 'desc')
        ->paginate(50);
        return view('main.recursos.data', compact('data_req'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        $datos = [
            'accion'   => 'guardar'
        ];
        $modulos = Modulos::where('MODU_TIPO', 1)->get();
        return view('main.recursos.crear', compact('datos','modulos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarRecursos $request)
    {
        try {
            Recursos::create($request->validated());
            return $this->vista();
        } catch (\Throwable $th) {
            return response()->json(['mensaje' => 'err']);
        }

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
            'info' => Recursos::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        $modulos = Modulos::where('MODU_TIPO', 1)->get();
        return view('main.recursos.crear', compact('datos','modulos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarRecursos $request, $id)
    {
        Recursos::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function eliminar(Request $request, $id)
    {
        try {
            Recursos::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Recursos::orderBy('RECU_ID', 'desc')->paginate(50);
        return view('main.recursos.data', compact('data_req'));
    }
}
