<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarOficina;
use App\Models\Municipios;
use App\Models\Oficina;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class oficinaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Oficina::orderBy('OFIC_ID', 'desc')->paginate(50);
        return view('main.oficinas.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Oficina::where('OFIC_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('OFIC_ID', 'desc')
        ->paginate(50);
        return view('main.oficinas.data', compact('data_req'));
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
        $municipios = Municipios::get();
        return view('main.oficinas.crear', compact('datos', 'municipios'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarOficina $request)
    {
        try {
            Oficina::create($request->validated());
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
            'info' => Oficina::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        $municipios = Municipios::get();
        return view('main.oficinas.crear', compact('datos', 'municipios'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarOficina $request, $id)
    {
        Oficina::findOrFail($id)->update($request->validated());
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
            Oficina::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Oficina::orderBy('OFIC_ID', 'desc')->paginate(50);
        return view('main.oficinas.data', compact('data_req'));
    }
}
