<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarTipoTitularDatos;
use App\Models\Tipo_Titular_Datos;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class tipotitulardatosCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Tipo_Titular_Datos::orderBy('TITDA_ID', 'desc')->paginate(50);
        return view('main.tipo-titular-datos.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Tipo_Titular_Datos::where('TITDA_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('TITDA_ID', 'desc')
        ->paginate(50);
        return view('main.tipo-titular-datos.data', compact('data_req'));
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
        return view('main.tipo-titular-datos.crear', compact('datos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarTipoTitularDatos $request)
    {
        Tipo_Titular_Datos::create($request->validated());
        return $this->vista();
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
            'info' => Tipo_Titular_Datos::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.tipo-titular-datos.crear', compact('datos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarTipoTitularDatos $request, $id)
    {
        Tipo_Titular_Datos::findOrFail($id)->update($request->validated());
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
            Tipo_Titular_Datos::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Tipo_Titular_Datos::orderBy('TITDA_ID', 'desc')->paginate(50);
        return view('main.tipo-titular-datos.data', compact('data_req'));
    }
}
