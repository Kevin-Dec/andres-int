<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $data_req = Menu::select('*', DB::raw('(select MENU_ETIQUETA from menu m where m.MENU_ID = menu.MENU_PADRE) as MenuPadre'))
        ->orderBy('MENU_ID', 'asc')->paginate(10)->withPath(route('menus.buscador'));

        return view('main.menu.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = ''){
            $query = $palabra;
            $data_req = Menu::where('MENU_ETIQUETA', 'LIKE','%'.$query.'%')
                              ->orWhere('MENU_TIPO', 'LIKE', '%'.$query.'%')
                              ->orderBy('MENU_ID', 'asc')->paginate(10)->withPAth(route('menus.buscador') . '?buscar=' . $query);

            return view('main.menu.buscar', compact('data_req'));
          }

    public function verModal(Request $request)
    {
        if ($request->Id > 0) {
            $Info = Menu::find($request->Id);
        }else{
            $Info = new Menu();
        }
        $MenusPadres = Menu::where('MENU_URL','#')->get();
        return view('main.menu.crear', compact('Info', 'request','MenusPadres'));
    }

    public function guardar(ValidarMenu $request)
    {
        try {
            $dat = new Menu();

            if ($request->Id > 0) {
                $dat = Menu::where('MENU_ID',$request->Id)->select('*', DB::raw('(select MENU_ETIQUETA from menu m where m.MENU_ID = menu.MENU_PADRE) as MenuPadre'))->first();
            }

            $dat->MENU_ETIQUETA = $request->MENU_ETIQUETA;
            $dat->MENU_TIPO = $request->MENU_TIPO;
            $dat->MENU_PADRE = $request->MENU_PADRE;
            $dat->MENU_BAR = $request->MENU_BAR;
            $dat->save();
            return view('main.menu.data', compact('dat'));
        } catch (\Throwable $th) {
            return response()->json(['mensaje' => 'err']);
        }
    }

    public function Eliminar(Request $request){
        Menu::find($request->Id)->delete();
    }

}
