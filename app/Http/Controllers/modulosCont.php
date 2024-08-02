<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarModulos;
use App\Models\Modulos;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class modulosCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Modulos::orderBy('MODU_ID', 'desc')->paginate(50);
        return view('main.modulos.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Modulos::where('MODU_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('MODU_ID', 'desc')
        ->paginate(50);
        return view('main.modulos.data', compact('data_req'));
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
        return view('main.modulos.crear', compact('datos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarModulos $request)
    {
        try {
            Modulos::create($request->validated());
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
            'info' => Modulos::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.modulos.crear', compact('datos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarModulos $request, $id)
    {
        Modulos::findOrFail($id)->update($request->validated());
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
            Modulos::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Modulos::orderBy('MODU_ID', 'desc')->paginate(50);
        return view('main.modulos.data', compact('data_req'));
    }
}
