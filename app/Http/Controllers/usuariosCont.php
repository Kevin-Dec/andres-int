<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarUsuarios;
use App\Models\Perfiles;
use App\Models\Usuarios;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class usuariosCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Usuarios::with('perfiles')->orderBy('USUA_ID', 'desc')->paginate(50);
        return view('main.usuarios.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador(Request $request)
    {
        $query = trim($request->get('buscar'));
        $data_req = Usuarios::with('perfiles')->where('USUA_EMAIL', 'LIKE','%'.$query.'%')
        ->orderBy('USUA_ID', 'desc')
        ->paginate(50);
        return view('main.usuarios.data', compact('data_req'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function crear(Request $request)
    {
        $datos = [
            'accion' => 'guardar'
        ];
        $perfiles = Perfiles::get();
        return view('main.usuarios.crear', compact('datos','perfiles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function guardar(Request $request)
    {
        if($request->USUA_PASS == $request->USUA_PASS2){
            Usuarios::create($request->validated());
            return $this->vista();
        }else{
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
            'info' => Usuarios::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        $perfiles = Perfiles::get();
        return view('main.usuarios.crear', compact('datos', 'perfiles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(Request $request, $id)
    {
        Usuarios::findOrFail($id)->update($request->validated());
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
            Usuarios::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista(){
        $data_req = Usuarios::with('perfiles')->orderBy('USUA_ID', 'desc')->paginate(50);
        return view('main.usuarios.data', compact('data_req'));
    }
}
