<?php

namespace App\Http\Controllers;

use App\Models\Oficina;
use App\Models\Perfiles;
use App\Models\Roles;
use App\Models\Tecnicos;
use App\Models\Unidad;
use App\Models\Usuario;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class usuarioCont extends Controller {

    public function index() {
        $data_req = Usuario::whereIn('TIPO_ID', $this->GetTipos())
        ->paginate(50)->withPath(route('usuario.buscador'));
        return view('main.usuario.index', compact('data_req'));
    }

    public function ChangePass(Request $request) {

        $password = password_hash($request->password, PASSWORD_DEFAULT);

        Usuario::where('usua_id', Session::get('user-info')->USUA_ID)
        ->update(['usua_pass' => $password, 'usua_cambio_pass' => 0]);

        $user = Session::get('user-info');
        $user->USUA_CAMBIO_PASS = 0;
        Session::put('user-info', $user);
    }

    private function GetTipos() {
        $tipos = [];

        if(in_array(29, Session::get('privilegios'))){
            $tipos[] = 'I';
        }

        if(in_array(30, Session::get('privilegios'))){
            $tipos[] = 'P';
        }

        return $tipos;
    }

    public function buscador($tipo = 0, $palabra = '') {

        $vistas = ['main.usuario.data-search', 'main.usuario.tecnico-usuario', 'main.usuario.titular-usuario'];
        $query = $palabra;
        $data_req = Usuario::with('roles')->whereIn('TIPO_ID', $this->GetTipos())
        //->where('USUA_ACTIVO',1)
        ->where('USUA_LOGIN', 'LIKE','%'.$query.'%')
        ->orwhere('USUA_NOMBRE','LIKE','%'. $query.'%')
        ->orderBy('USUA_LOGIN', 'desc')->paginate(50)
        ->withPath(route('usuario.buscador', [$tipo, $palabra]));
        return view($vistas[$tipo], compact('data_req', 'tipo'));
    }

    public function crear(Request $request) {
        $datos = [
            'accion' => 'guardar'
        ];
        $perfiles = Perfiles::get();
        return view('main.usuario.crear', compact('datos','perfiles'));
    }

    public function guardar(Request $request) {
        $Existe = Usuario::where('USUA_LOGIN', $request->Correo)->get();

        if(count($Existe) > 0  && $Existe[0]->USUA_ID != $request->Id){
            return response()->json('^El correo ingresado ya esta siendo utilizado', 500);
        }

        $User = new Usuario();
        if($request->Id > 0){
            $User = $Existe[0];
        }else{

            $Pass = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);
            $User->USUA_PASS = password_hash($Pass, PASSWORD_DEFAULT);
            $User->USUA_CAMBIO_PASS = 1;
            $User->TIPO_ID = 'I';
            $User->FECHA_INSERT = date('Y-m-d H:i:s');
            $User->USUA_LOGIN = $request->Correo;

            try{

                $info = '<table>';
                $info .= "<tr> <td><b>Usuario:</b></td>  <td>$request->Correo</td>  </tr>";
                $info .= "<tr>  <td><b>Password</b></td> <td>$Pass</td> </tr>";
                $info .= '</table>';
                EnviarCorreo($User->USUA_LOGIN, 'Password temporal', $info);

            }catch(Exception $ex){ };
        }

        $User->USUA_NOMBRE = $request->Nombre;
        $User->USUA_ACTIVO = $request->Activo;
        $User->UNID_ID = $request->Unidad;
        $User->OFIC_ID = $request->Oficina;
        $User->TIPO_FIRMA = $request->firmaElectronica;
        $User->ROL_ID = $request->Rol;
        $User->save();

        if($request->Id == 0){
            // Aqui es necesario enviar un correo
            $Tec = new Tecnicos();
            $Tec->TECN_ALIAS = $request->Nombre;
            $Tec->USUA_ID = $User->USUA_ID;
            $Tec->TECN_ACTIVO = 1;
            $Tec->save();
        }

        return view('main.usuario.data', ['dat' => $User]);
    }


    public function refrescar(Request $request) {
        return $this->vista();
    }

    public function ShowModal(Request $request) {
        if($request->Id > 0){
            $Info = Usuario::find($request->Id);
        }else{
            $Info = new Usuario();
        }

        $perfiles = Perfiles::get();
        $Oficinas = Oficina::where('OFIC_ESTADO', 1)->get();

        $Unidades = Unidad::where('UNID_ACTIVO', 1)->get();
        $Roles = Roles::where('ROL_TIPO','I')->get();

        return view('main.usuario.crear', compact('Info', 'perfiles','request','Roles','Oficinas','Unidades'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function actualizar(Request $request, $id) {
        Usuario::findOrFail($id)->update($request->validated());
        return $this->vista();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function eliminar(Request $request, $id) {
        try {
            Usuario::destroy($id);
        } catch (QueryException $exception) {
            return response()->json(['mensaje' => 'err']);
        }
        return response()->json(['mensaje' => 'ok']);
    }

    public function vista() {
        $data_req = Usuario::with('roles')->orderBy('USUA_ID', 'desc')->paginate(50);
        return view('main.usuario.data', compact('data_req'));
    }


    //METODOS PARA GUARDAR CREDENCIALES FIRMA ELECTRÓNICA
    public function modalCredenciales() {

       $credenciales = Usuario::where('USUA_ID', $user = Session::get("id_usuario"))->select('ID_USUARIO_FIRMA', 'PASSWORD_USUARIO_FIRMA')->first();

       $usuario = $credenciales->ID_USUARIO_FIRMA;
       $contraseña = $credenciales->PASSWORD_USUARIO_FIRMA;

        return view('main.usuario.credencialesFirmaElectronica', compact('usuario', 'contraseña') );

    }


    public function saveCredentials(Request $request) {

        $user = Session::get("id_usuario");

        $usuario = Usuario::where('USUA_ID', $user)->first();

        $usuario->ID_USUARIO_FIRMA = $request->ID_USUARIO_FIRMA;
        $usuario->PASSWORD_USUARIO_FIRMA = $request->CONTRASENIA_USUARIO_FIRMA;


        $usuario->save();

    }

    ///VERIFICACION EN DOS PASOS///

    public function verificacion() {

        return view('auth.verificacion');

    }


    public function showDashboard()
{
    $Titulo = "Panel de Control"; // La variable $Titulo que la vista espera

    return view('main.proyectos.dashboard_index', compact('Titulo'));
}
    
    public function verifyCode(Request $request) {

        $request->validate([
            'confirmacion' => 'required|string',
        ]);

        Log::info($request);

        $USUA_ID = Session::get('partial_auth');
        Log::info($USUA_ID);

        $usuario = Usuario::find($USUA_ID);
        Log::info($usuario);

        //generar cookie unica de acceso al dispositivo

        $newDeviceToken = Str::random(80);


        $cookie = cookie (
            'device_token',
            $newDeviceToken,
            300,
            null,
            null,
            true, // Secure (requiere HTTPS)
            true  // HttpOnly
        );



        if($usuario &&  ($request->confirmacion == $usuario->CODIGO_VERIFICACION)) {
            Auth::login($usuario);
            $usuario->VERIFICADO = 1;
            $usuario->CONTROL_ALERTA = 1;
            $usuario->DEVICE_TOKEN_USER = $newDeviceToken;
            $usuario->save();

            session()->forget('partial_auth');
            $this->correoAlertaInicioSesion($usuario->USUA_ID);
            return redirect()->route('panel-principal')->withCookie($cookie);


        } else {

            return back()->withErrors(['confirmacion' => 'El código de verificación que proporcionastes es incorrecto.']);

        }

    }


    public static function correoAlertaInicioSesion($usuario) {

        //Datos del usuario
        $bucarUsuario = Usuario::find($usuario);

        //Obtener fecha
        $fechaInicioSesion = Carbon::now()->locale('es')->isoFormat('dddd D \d\e MMMM \d\e\l Y  HH:mm');

        //dispositivo
        $dispositivoAcceso = $_SERVER['HTTP_USER_AGENT'];

        //obtener ip_publica
        
        try {
                // Intentar obtener la IP con un tiempo de espera corto (ej. 3 segundos)
                $response = Http::timeout(3)->get('http://checkip.amazonaws.com/');
                $ip = $response->successful() ? $response->body() : '127.0.0.1';
            } catch (\Exception $e) {
                // Si falla (sin internet), usar una IP por defecto
                $ip = '127.0.0.1';
            }
       
       
        


        $Template = histoActividadController::GetTemplateEmail(59);
        $TemplateCuerpo = $Template->FORC_FORMATO;
        $Asunto = $Template->FORC_ASUNTO;

        //obtener nota confidencial
        $TemplateNote = histoActividadController::GetTemplateEmail(2);
        $templateConfidencialNote = $TemplateNote->FORC_FORMATO;

        //construir cuerpo del correo y hacer envío
        $TemplateCuerpo = str_replace(["#usuario","#correo","#fecha","#dispositivo","#ip"],[$bucarUsuario->USUA_NOMBRE,$bucarUsuario->USUA_LOGIN,$fechaInicioSesion,$dispositivoAcceso,$ip], $TemplateCuerpo);
        $TemplateHtml = histoActividadController::GetTemplateEmail(3)->FORC_FORMATO;
        $TemplateHtml = str_replace(["#CUERPO_EMAIL","#NOTA_CONFIDENCIAL"],[$TemplateCuerpo, $templateConfidencialNote], $TemplateHtml);
        EnviarCorreo($bucarUsuario->USUA_LOGIN,$Asunto, $TemplateHtml);


    }

    public function mostrarCambiarPassView(){

        return view('main.usuario.reset-password');
    }

    ///VERIFICACION EN DOS PASOS///

}
