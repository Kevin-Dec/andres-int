<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarSectores;
use App\Models\Categorizacion;
use App\Models\Sector;
use GrahamCampbell\ResultType\Result;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Opis\Closure\SecurityProvider;

class sectorCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Sector::orderBy(DB::raw('COALESCE(SECT_PADRE, SECT_ID), SECT_PADRE IS NOT NULL, SECT_ID'))->paginate(111)->withPath(route('sector.buscador'));
        return view('main.sectores.index', compact('data_req'));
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(ValidarSectores $request, $id)
    {
        Sector::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    public function vista(){
        $data_req = Sector::orderBy('SECT_ID', 'desc')->paginate(50);
        return view('main.sectores.data', compact('data_req'));
    }

    public function ShowEditModal(Request $request)
    {
        if ($request->Id > 0) {
            $Info = Sector::find($request->Id);
        }else{
            $Info = new Sector();
            $Info->SECT_PADRE = $request->Padre;
        }

        $SectoresPadres = DB::select('SELECT SECT_ID,SECT_NOMBRE, SECT_PADRE, SECT_NOMBREGENERAL FROM sector WHERE SECT_PADRE IS NULL and SECT_NOMBREGENERAL is not null');
        $categorias = Categorizacion::all();

        return view('main.sectores.crear', compact('Info','request','SectoresPadres', 'categorias'));
    }

    public function ShowEditModalp(Request $request)
    {
        if ($request->Id > 0) {
            $Info = Sector::find($request->Id);
        }else{
            $Info = new Sector();
        }

        $data_req = DB::select('select SECT_NOMBREGENERAL, SECT_ID, SECT_NOMBRE from sector WHERE SECT_NOMBREGENERAL is not null GROUP BY SECT_NOMBREGENERAL');
        $categorias = Categorizacion::all();
        return view('main.sectores.principal-crear', compact('Info','request','data_req', 'categorias'));
    }

    public function EditSector(Request $request)
    {
        if($request->Id == 0){
            $dat = new Sector();
        }else{
            $dat = Sector::find($request->Id);
        }
        $dat->SECT_CODIGO = $request->codigo;
        $dat->SECT_NOMBRE = $request->nombre;
        $dat->SECT_PADRE = $request->padre;
        $dat->SECT_NOMBREGENERAL = $request->general;
        $dat->SECT_NIVEL = $request->Visible;
        $dat->SECT_VISIBLE = $request->estado;
        $dat->CATE_ID = $request->categoria;
        $dat->save();

        return view('main.sectores.item-sector', compact('dat'));
    }

    public function EditSectorp(Request $request)
    {
        if($request->Id == 0){
            $dat = new Sector();
        }else{
            $dat = Sector::find($request->Id);
        }
        $dat->SECT_CODIGO = $request->codigo;
        $dat->SECT_NOMBRE = $request->nombre;
        $dat->SECT_PADRE = $request->padre;
        $dat->SECT_NOMBREGENERAL = $request->general;
        $dat->SECT_NIVEL = $request->nivel;
        $dat->SECT_VISIBLE = $request->estado;
        $dat->save();

        return view('main.sectores.data', compact('dat'));
    }

    public function buscador($palabra = '')
    {
            $query = $palabra;
            $data_req = Sector::where('SECT_NOMBRE', 'LIKE','%'.$query.'%')
            ->orderBy('SECT_ID', 'desc')
            ->paginate(100)->withPath(route('sector.buscador', [$query]));
            return view('main.sectores.data-search', compact('data_req'));

    }

    public function eliminar(Request $request, $id)
    {
        try{
            Sector::destroy($id);
        }catch(QueryException $e){
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }
}
