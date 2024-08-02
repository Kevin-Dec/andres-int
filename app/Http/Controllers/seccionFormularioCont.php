<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarSeccionFormulario;
use App\Models\SeccionFormulario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class seccionFormularioCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = SeccionFormulario::orderBy('SECF_ID', 'asc')->paginate(50)
        ->withPath(route('seccion_formulario.buscador'));
        return view('main.seccion_formulario.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = '')
    {
        $data_req = SeccionFormulario::where('SECF_NOMBRE', 'LIKE','%'.$palabra.'%')
        ->orderBy('SECF_ID', 'asc')
        ->paginate(50)->withPath(route('seccion_formulario.buscador', [$palabra]));
        return view('main.seccion_formulario.data-search', compact('data_req'));
    }

    public function ShowModal(Request $request)
    {
        if($request->Id > 0){
            $Info = SeccionFormulario::find($request->Id);
        }else{
            $Info = new SeccionFormulario();
        }

        return view('main.seccion_formulario.crear', compact('Info','request'));
    }

    public function guardar(ValidarSeccionFormulario $request)
    {
        try {

            $dat = new SeccionFormulario();

            if($request->Id > 0){
                $dat = SeccionFormulario::find($request->Id);
            }

            $dat->SECF_NOMBRE = $request->SECF_NOMBRE;
            $dat->SECF_ORDEN = $request->SECF_ORDEN;
            $dat->save();
            return view('main.seccion_formulario.data', compact('dat'));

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
            'info' => SeccionFormulario::findOrFail($id),
            'accion'   => 'actualizar'
        ];
        return view('main.seccion_formulario.crear', compact('datos'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function eliminar(Request $request)
    {
        SeccionFormulario::find($request->Id)->delete();
    }

    public function vista(){
        $data_req = SeccionFormulario::orderBy('SECF_ID', 'asc')->paginate(50);
        return view('main.seccion_formulario.data', compact('data_req'));
    }
}
