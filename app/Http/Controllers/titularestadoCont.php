<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarTitularEstado;
use App\Models\Titular_Estado;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class titularestadoCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Titular_Estado::orderBy('TITE_ID', 'desc')->paginate(50);
        return view('main.titular-estado.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Titular_Estado::where('TITE_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('TITE_ID', 'desc')
        ->paginate(50);
        return view('main.titular-estado.data', compact('data_req'));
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
        return view('main.titular-estado.crear', compact('datos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(ValidarTitularEstado $request)
    {
        Titular_Estado::create($request->validated());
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
            'info' => Titular_Estado::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.titular-estado.crear', compact('datos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarTitularEstado $request, $id)
    {
        Titular_Estado::findOrFail($id)->update($request->validated());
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
            Titular_Estado::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Titular_Estado::orderBy('TITE_ID', 'desc')->paginate(50);
        return view('main.titular-estado.data', compact('data_req'));
    }
}
