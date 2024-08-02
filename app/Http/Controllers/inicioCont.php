<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarDepartamentos;
use App\Models\Departamentos;
use App\Models\Estado_General;
use App\Models\Inicio;
use App\Models\NotificacionEmail;
use App\Models\Proyecto;
use App\Models\TipoAsignacion;
use App\Models\Titulares;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use App\Models\Usuarios;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpParser\Node\Stmt\Continue_;
use PhpParser\Node\Stmt\Else_;

class inicioCont extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $conteos_estados = DB::select("select count(*) as counteo_users,
        (select count(*) from usuario where USUA_ACTIVO = 1) as estado_user,
        (select count(*) from proyecto p, actividad a where p.ACTI_ID = a.ACTI_ID and a.ESTG_ID = 6) as proyecto_pendiente,
        (select count(*) from proyecto where PROY_ACTIVO = 1) as conteo_proyectos from usuario");

        $tecnicos = DB::select('SELECT count(*) as cantidadTecnicos, (select count(TECN_ACTIVO) FROM tecnico where TECN_ACTIVO = 1) as activosTec from tecnico');

        foreach($tecnicos as $tecnico){
            $cantidadTecnico = $tecnico->cantidadTecnicos;
            $estadoTecnico = $tecnico->activosTec;
        }

        foreach($conteos_estados as $conteo){
            $user_count = $conteo->counteo_users;
            $project_count = $conteo->conteo_proyectos;
            $estado_user = $conteo->estado_user;
            $estado_proyecto = $conteo->proyecto_pendiente;
        }

        $grafico = Usuario::select(DB::raw('count(*) as conteo'))
        ->where('FECHA_INSERT','>=', DB::raw('DATE_SUB(NOW(), INTERVAL 6 month)'))
        ->groupBy(DB::raw('Month(FECHA_INSERT)'))
        ->pluck('conteo');

        $meses = Usuario::select(DB::raw('MonthName(FECHA_INSERT) as month'))
        ->where('FECHA_INSERT','>=', DB::raw('DATE_SUB(NOW(), INTERVAL 6 month)'))
        ->groupBy(DB::raw('Month(FECHA_INSERT)'))
        ->pluck('month');

        $datos = array();

        foreach($meses as $index => $mes){
            if ($mes == 'January') {
                $mes = 'Ene';
            }else if($mes == 'February'){
                $mes = 'Feb';
            }else if($mes == 'April'){
                $mes = 'Abr';
            }else if($mes == 'May'){
                $mes = 'May';
            }else if($mes == 'June'){
                $mes = 'Jun';
            }else if($mes == 'July'){
                $mes = 'Jul';
            }else if($mes == 'August'){
                $mes = 'Ago';
            }else if($mes == 'September'){
                $mes = 'Sep';
            }else if($mes == 'October'){
                $mes = 'Oct';
            }else if($mes == 'November'){
                $mes = 'Nov';
            }else if($mes == 'December'){
                $mes = 'Dic';
            }

            if(isset($grafico[$index])){
                $datos[$mes] = $grafico[$index];
            }
        }

        $proy = Proyecto::select(DB::raw('count(*) as conteo'))
        ->where('PROY_FCREACION','>=', DB::raw('DATE_SUB(NOW(), INTERVAL 6 month)'))
        ->groupBy(DB::raw('Month(PROY_FCREACION)'))
        ->pluck('conteo');

        $fecha = Proyecto::select(DB::raw('MonthName(PROY_FCREACION) as month'))
        ->where('PROY_FCREACION','>=', DB::raw('DATE_SUB(NOW(), INTERVAL 6 month)'))
        ->groupBy(DB::raw('Month(PROY_FCREACION)'))
        ->pluck('month');

        $dato = array();
        foreach($fecha as $index => $fechas){
            if ($fechas == 'January') {
                $fechas = 'Ene';
            }else if($fechas == 'February'){
                $fechas = 'Feb';
            }else if($fechas == 'April'){
                $fechas = 'Abr';
            }else if($fechas == 'May'){
                $fechas = 'May';
            }else if($fechas == 'June'){
                $fechas = 'Jun';
            }else if($fechas == 'July'){
                $fechas = 'Jul';
            }else if($fechas == 'August'){
                $fechas = 'Ago';
            }else if($fechas == 'September'){
                $fechas = 'Sep';
            }else if($fechas == 'October'){
                $fechas = 'Oct';
            }else if($fechas == 'November'){
                $fechas = 'Nov';
            }else if($fechas == 'December'){
                $fechas = 'Dic';
            }

            if(isset($proy[$index])){

                $dato[$fechas] = $proy[$index];
            }
        }


        $uniont = DB::select('select DISTINCT eg.ESTG_ID, ESTG_NOMBRE, count(*) as total, c.CATE_ID from proyecto p inner join categorizacion c on c.CATE_ID = p.CATE_ID
        inner join evaluacion e on e.proy_id = p.PROY_ID and e.EVAL_ACTIVO = 1 inner join actividad a on a.ACTI_ID = e.ACTI_ID RIGHT join estado_general eg on
        eg.ESTG_ID = a.ESTG_ID where PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 MONTH) and p.CATE_ID in (1, 2, 3, 7) group by eg.ESTG_ID, CATE_NOMBRE order by eg.ESTG_ID');

        $N1 = $N2 = $N3 = 0;

        $Estados = Estado_General::all();

        foreach($Estados as $item){
            $item->PROYECTO = $item->ESTG_NOMBRE;

            $item->N1 = $item->N2 = $item->N3 = 0;

            foreach($uniont as $data){

                if($data->ESTG_ID != $item->ESTG_ID){
                    continue;
                }

                switch($data->CATE_ID){
                    case 1:
                        $item->N1 += $data->total;
                        $N1 += $data->total;
                        break;
                    case 2:
                        $item->N2 += $data->total;
                        $N2 += $data->total;
                        break;
                    case 3:
                        $item->N3 += $data->total;
                        $N3 += $data->total;
                        break;
                    case 7:
                        $item->N2 += $data->total;
                        $N2 += $data->total;
                        break;
                }

            }

            unset($item->ESTG_ID,$item->ESTG_NOMBRE,  $item->ESTG_DESCRIPCION);
        }

        $uniont = $Estados;

        $prestadores = DB::select('SELECT count(*) as cantidadPre FROM prestadores_servicios_ambientales');
        $prestadoresV = DB::select('SELECT count(*) as PrestadoresVencidos FROM prestadores_servicios_ambientales where FECHA_INGRESO >= DATE_SUB(NOW(), INTERVAL 1 year)');

        foreach($prestadores as $prestador){
            $cantidadPres = $prestador->cantidadPre;
            foreach($prestadoresV as $vencidos){
                $prestVencidos = $vencidos->PrestadoresVencidos;
            }
        }


        return view('main.inicio.index', compact('user_count', 'project_count', 'estado_user', 'estado_proyecto',
                                                 'cantidadTecnico', 'estadoTecnico', 'datos', 'dato', 'uniont', 'N1', 'N2', 'N3','cantidadPres', 'prestVencidos'));
    }

    public function Notificaciones(){

        $Notificaciones = NotificacionEmail::where('id_usuario_destino', Session::get('id_usuario'))->orderBy('fecha_insert', 'desc')
        ->paginate(20)->withPath(route('pager-notificacion'));

        return view('main.inicio.notificaciones', compact('Notificaciones'));
    }

    public function VerNotificacion(NotificacionEmail $info){
        $info->visto = 1;
        $info->save();
        return view('main.inicio.info-notificacion', compact('info'));
    }

    public function PagerNoty(){

        $Notificaciones = NotificacionEmail::where('id_usuario_destino', Session::get('id_usuario'))->orderBy('fecha_insert', 'desc')
        ->paginate(20)->withPath(route('pager-notificacion'));

        return view('main.inicio.notificacion-item', compact('Notificaciones'));
    }

    public function GetModalPass(){
        return view('auth.modal_pass');
    }

    public function CambiarPass(Request $request){

        $User = Usuario::where('USUA_LOGIN', $request->Email)->first();
        if(!isset($User->USUA_LOGIN)){
            return response()->json('^El correo ingresado no existe', 500);
        }

        try{
            $Pass = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);
            $User->USUA_PASS = password_hash($Pass, PASSWORD_DEFAULT);
            $User->USUA_CAMBIO_PASS = 1;
            $User->save();

            $PlantillaMail = histoActividadController::GetTemplateEmail(11);
            $Template = str_replace(['#encabezado', '#Usuario', '#Password', '#Mensaje'],
            ['TEMPORAL', $User->USUA_LOGIN, $Pass, 'Ingrese al sistema con este password, inmediatamente se le pedira que ingrese uno nuevo.'], $PlantillaMail->FORC_FORMATO);
            EnviarCorreo($User->USUA_LOGIN, $PlantillaMail->FORC_ASUNTO, $Template);
        }catch(Exception $ex){
            return response()->json('^Ocurrio un error al procesar la solicitud', 500);
        }
        return 'Se envio a su correo una contraseña temporal';
    }

    public function verModal()
    {
        $data_req = Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')
                            ->join('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
                            ->join('titular','titular.TITU_ID', 'proyecto.TITU_ID')
                            ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
                            ->where('proyecto.CATE_ID','1')->get();

        return view('main.inicio.modal', compact('data_req'));
    }

    public function verModaln()
    {
        $data_req = Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')
                            ->join('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
                            ->join('titular','titular.TITU_ID', 'proyecto.TITU_ID')
                            ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
                            ->where('proyecto.CATE_ID','2')->get();

        return view('main.inicio.modaln', compact('data_req'));
    }

    public function verModalc()
    {
        $data_req = Proyecto::join('actividad','actividad.ACTI_ID','proyecto.ACTI_ID')
                            ->join('estado_general','actividad.ESTG_ID','estado_general.ESTG_ID')
                            ->join('titular','titular.TITU_ID', 'proyecto.TITU_ID')
                            ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
                            ->where('proyecto.CATE_ID','3')->get();

        return view('main.inicio.modalc', compact('data_req'));
    }
}
