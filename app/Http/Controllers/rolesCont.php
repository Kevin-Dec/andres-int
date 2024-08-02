<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Privilegio;
use App\Models\Roles;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class rolesCont extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_req = Roles::paginate(10)->withPath(route('perfiles.buscador'));
        return view('main.perfiles.index', compact('data_req'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function buscador($palabra = '')
    {
        $query = $palabra;
        $data_req = Roles::where('ROL_NOMBRE', 'LIKE','%'.$query.'%')
        ->orderBy('ROL_NOMBRE')
        ->paginate(10)->withPath(route('perfiles.buscador', [$palabra]));
        return view('main.perfiles.data-search', compact('data_req'));
    }

    public function EditRol(Request $request){
        if($request->Id == 0){
            $dat = new Roles();
        }else{
            $dat = Roles::find($request->Id);
        }
        $dat->ROL_NOMBRE = $request->NombrePerfil;
        $dat->ROL_TIPO = $request->Tipo;
        $dat->ROL_VISIBLE = $request->Visible;
        $dat->save();

        return view('main.perfiles.data', compact('dat'));
    }

    public function ShowMenus(Request $request){
        $Menus = DB::select('select m.*,ROL_ID from menu_rol mr RIGHT JOIN menu m on mr.ROL_ID = ? and mr.MENU_ID = m.MENU_ID order by MENU_ETIQUETA', [$request->Id]);
        $rol_id = $request->Id;
        Session::put('rol_id', $request->Id);
        return view('main.perfiles.modal_menus', compact('Menus','rol_id'));
    }

    public function EditPermiso(Request $request){
        $item = Menu::find($request->Id);
        if($request->Tipo == 1){
            DB::delete('delete from menu_rol where MENU_ID = ? and ROL_ID = ?',[$request->Id, $request->Rol]);
        }else{
            DB::insert('insert into menu_rol values(?,?)',[$request->Id, $request->Rol]);
            $item->ROL_ID = $request->Rol;
        }

        $rol_id = $request->Rol;
        return view('main.perfiles.menu_item',compact('item','rol_id'));
    }


    public function EditarPrivilegio(Request $request){

        $item = Privilegio::find($request->Id);
        if($request->Tipo == 1){
            DB::delete('delete from rol_privilegio where PRIV_ID = ? and ROL_ID = ?',[$request->Id, Session::get('rol_id')]);
        }else{
            DB::insert('insert into rol_privilegio values(?,?)',[Session::get('rol_id'), $request->Id]);
            $item->ROL_ID = Session::get('rol_id');
        }

        return view('main.perfiles.item_permiso',compact('item'));
    }

    public function ShowEditModal(Request $request){

        if($request->Id == 0){
            $Info = new Roles();
        }else{
            $Info = Roles::find($request->Id);
        }

        return view('main.perfiles.crear', compact('Info','request'));
    }

    public function GetPermisosByMenu(Request $request){
        $Permisos = DB::select('select p.*, ROL_ID from privilegio p left join rol_privilegio rp on rp.ROL_ID = ? and rp.PRIV_ID = p.PRIV_ID where MENU_ID = ?', [Session::get('rol_id'), $request->IdMenu]);

        return view('main.perfiles.permisos_list',compact('request','Permisos'));
    }

    public function EliminarRol(Request $request)
    {
        $Total = Usuario::where('ROL_ID', $request->Id)->count();

        if($Total > 0){
            return response()->json('^Existen usuarios con este perfil', 500);
        }

        Roles::find($request->Id)->delete();

    }
}
