<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\ProyectoHelpDesk;

class ProyectoHelpDeskController extends Controller
{
    //
    public function guardar(Request $request){

        $userId = session::get("id_usuario");
        $proyectoHelpDesk = new ProyectoHelpDesk();
        if ($request->PRHD_ID > 0) {
            ///Edicion de datos
            $proyectoHelpDesk = ProyectoHelpDesk::find($request->PRHD_ID);
            //$proyectoHelpDesk->updated_at = $request->;
        }else{
            //Nuevo dato
            $proyectoHelpDesk->PROY_ID = $request->PROY_ID;
            $proyectoHelpDesk->USUA_ID = $userId;
            $proyectoHelpDesk->USUA_NOMBRE = "";
            $proyectoHelpDesk->TIPO_SEGUIMIENTO = "";
            //$proyectoHelpDesk->created_at = $request->;
        }

        $proyectoHelpDesk->PRHD_NOTA = $request->PRHD_NOTA;
        $proyectoHelpDesk->PRHD_TELEFONO = $request->PRHD_TELEFONO;
        $proyectoHelpDesk->PRHD_EMAIL = $request->PRHD_EMAIL;

        $proyectoHelpDesk->save();

        $item = ProyectoHelpDesk::where("PROY_ID", $proyectoHelpDesk->PROY_ID)
        ->join('usuario', 'proyecto_help_desk.USUA_ID', '=', 'usuario.USUA_ID')
        ->select('proyecto_help_desk.*', 'usuario.USUA_NOMBRE')
        ->orderBy("PRHD_ID","desc")->first();

        return view('main.proyectos.detalle-tabs.help-desk.item-help-desk', ['item' => $item]);
    }

    public function ShowModal(Request $request){
        $EvalActual = Session::get('EvalActual');
        if($request->Id == 0){
            $InfoItem = new ProyectoHelpDesk();
        }else{
            $InfoItem = ProyectoHelpDesk::find($request->Id);
        }
        return view('main.proyectos.detalle-tabs.help-desk.modal', compact('EvalActual','request', 'InfoItem'));
    }
}
