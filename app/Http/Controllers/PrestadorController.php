<?php

namespace App\Http\Controllers;

use App\ClasesExternas\MetodosGenerales;
use App\Models\Pregunta_Opcion;
use App\Models\PrestadorCalificacion;
use App\Models\PrestadorProyecto;
use App\Models\PrestadorRespuestas;
use App\Models\PrestadorServicios;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PrestadorController extends Controller
{
    public function BuscarEnProyecto(Request $request){

        $items = PrestadorServicios::where('NOMBRE', 'like',"%{$request->Filtro}%")
        ->orwhere('GRADO_ACADEMICO', 'like',"%{$request->Filtro}%")->limit(50)->get();
        return view('main.prestadores_servicios.items-busqueda', compact('items'));
    }

    public function GetList(){
        $items = PrestadorServicios::select('id','NOMBRE','GRADO_ACADEMICO','NUMERO_DOCUMENTO','TELEFONO','E_MAIL','FECHA_INGRESO')
        ->paginate(15)->withPath(route('prestadores.buscador'));
        return view('main.prestadores_servicios.index',compact('items'));
    }

    public function CambiarPrestador(Request $request){

        $IdProyecto = Session::get('EvalActual')->PROY_ID;
        $Existe = PrestadorProyecto::where('PROY_ID', $IdProyecto)->get();
        if(count($Existe) == 1){
            $Existe[0]->ID_PRESTADOR = $request->Item;
            $Existe[0]->save();
        }else{
            $nuevo = new PrestadorProyecto();
            $nuevo->PROY_ID = $IdProyecto;
            $nuevo->ID_PRESTADOR = $request->Item;
            $nuevo->save();
        }
        return $request->Nombre;
    }

    public function GetForm(Request $request){

        if($request->Id == 0){
            $Info = new PrestadorServicios();
            $tituloCheck = "Activar prestador";
            $mensaje = "Debe presionar el checkbox para activar el prestador de servicio ambiental";

        }else{
            $Info = PrestadorServicios::find($request->Id);
            $tituloCheck = "Actualizó Datos";
            $mensaje = "Al Ativar/Desactivar el checkbox automáticamente
            el prestador ambiental aparece Disponible/No disponible respectivamente";
        }

        return view('main.prestadores_servicios.modal-form', compact('request','Info','tituloCheck','mensaje'));
    }


    public function Buscar($palabra = ''){

        $items = PrestadorServicios::select('id','NOMBRE','GRADO_ACADEMICO','NUMERO_DOCUMENTO','TELEFONO','E_MAIL','FECHA_INGRESO')
        ->where('NOMBRE','like',"%$palabra%")->orwhere('GRADO_ACADEMICO','like',"%$palabra%")->orwhere('E_MAIL','like',"%$palabra%")
        ->paginate(15)->withPath(route('prestadores.buscador', [$palabra]));
        return view('main.prestadores_servicios.data',compact('items'));
    }

    public function SaveData(Request $request){
        if($request->Id == 0){
            $Info = new PrestadorServicios();
            $Info->FECHA_INGRESO = date('Y-m-d H:i:s');

        }else{
            $Info = PrestadorServicios::find($request->Id);
        }
        if($request->Sexo == 1)
        {
            $Info->SEXO = "Masculino";
        }
        else {
            $Info->SEXO = "Femenino";
        }

        $Info->NOMBRE = $request->Nombre;
        $Info->NUMERO_REGISTRO = $request->NumeroRegistro;
        $Info->GRADO_ACADEMICO = $request->GradoAcademico;
        $Info->NUMERO_DOCUMENTO = $request->NumeroDocumento;
        $Info->REPRESENTANTE_LEGAL = $request->RLegal;
        $Info->NUMERO_DOCUMENTOR = $request->NDocumentor;
        $Info->GIRO_ACTIVIDAD = $request->GActividad;
        $Info->NUMERO_ACTIVIDAD = $request->NActividad;
        $Info->DIRECCION_DOMICILIO = $request->DireccionD;
        $Info->DIRECCION_NOTIFICACION = $request->DireccionN;
        $Info->TELEFONO = $request->Telefono;
        $Info->FAX = $request->Fax;
        $Info->E_MAIL = $request->Email;
        $Info->NACIONALIDAD = $request->Nacionalidad;
        $Info->TPERSONA = $request->TPersona;
        $Info->OBSERVACIONES = $request->Obsevacion;
        if(isset($request->checkActualizoDatos)){
            $Info->ACTUALIZODATOS = 1;
        }else{

            $Info->ACTUALIZODATOS = 0;
        }


        $Info->save();
        $items = [$Info];
        $Edit = true;
        return view('main.prestadores_servicios.data',compact('items','Edit'));
    }

    public function AbrirModal(Request $request, $id){
        $prestadores = PrestadorServicios::whereNotNull('NOMBRE')->get();

        $datos = [
            'idEvaluacion' => $id,
            'idDetalle' => $request->_iddepende,
            'prestadores' => $prestadores
        ];

        return view('main.prestadores_servicios.crear', compact('datos'));
    }

    public function SaveDataPrestador(Request $request){
        $prestadorProyecto = new PrestadorProyecto();
        $prestadorProyecto->PROY_ID = $request->PROY_ID;
        $prestadorProyecto->ID_PRESTADOR = $request->id;
        $prestadorProyecto->save();
    }

    public function EliminarPrestador(Request $request){
        DB::delete('delete from prestador_proyecto where PROY_ID = ? and ID_PRESTADOR = ?', [$request->IdProyecto, $request->IdPrestador]);
        return " ";
    }

    public function GetModalCalificaciones(Request $request)
    {
        $Preguntas = array();
        $Respuestas = PrestadorRespuestas::where('PROY_ID', $request->IdProyecto)->where('PRES_ID', $request->IdPrestador)->where('TIPO_EVALUACION','I')
        ->join('pregunta as p', 'p.PREG_ID', 'prestador_respuestas.PREG_ID')->join('pregunta_opcion as po', 'po.PREO_ID', 'prestador_respuestas.OPCI_ID')->select('PREG_NOMBRE','OPCI_NOMBRE')->get();
        $Opciones = array();
        $calificacion = array();

        if(count($Respuestas) == 0){
            $Titulo = 'Preguntas';
            $Preguntas = DB::select('select PREG_NOMBRE,PREG_ID from pregunta where pregunta.SECT_ID = 124');
            $Opciones = DB::select('select OPCI_NOMBRE,PREO_ID from pregunta_opcion, pregunta, sector where pregunta_opcion.PREG_ID = pregunta.PREG_ID and pregunta.SECT_ID = sector.SECT_ID and pregunta.SECT_ID = 124 GROUP BY OPCI_NOMBRE');
        }else{
            $Titulo = 'Respuestas de evaluación';
            $Respuestas = PrestadorRespuestas::where('PROY_ID', $request->IdProyecto)->where('PRES_ID', $request->IdPrestador)->where('TIPO_EVALUACION','I')
            ->join('pregunta as p', 'p.PREG_ID', 'prestador_respuestas.PREG_ID')->join('pregunta_opcion as po', 'po.PREO_ID', 'prestador_respuestas.OPCI_ID')->select('PREG_NOMBRE','OPCI_NOMBRE')->get();
            $calificacion = PrestadorCalificacion::where('PROY_ID', $request->IdProyecto)->where('PRES_ID', $request->IdPrestador)->get();
        }

        return view('main.prestadores_servicios.calificar', compact('Preguntas', 'request', 'Respuestas', 'Titulo', 'Opciones', 'calificacion'));
    }

    public function CalificarPrestadores(Request $request)
    {
        $Puntuacion = 0;

        foreach($request->respuesta as $pregunta => $respuesta){
            $prestador = new PrestadorRespuestas();
            $prestador->PROY_ID = $request->IdProyecto;
            $prestador->PRES_ID = $request->IdPrestador;
            $prestador->PREG_ID = $pregunta;
            $prestador->TIPO_EVALUACION = 'I';
            $prestador->OPCI_ID = $respuesta;
            $prestador->save();
        }

        $valores = Pregunta_Opcion::whereIn('PREO_ID',PrestadorRespuestas::where('proy_id',$request->IdProyecto)->where('pres_id',$request->IdPrestador)->select('OPCI_ID'))->get();

        foreach($valores as $item){
            $Puntuacion += substr($item->OPCI_NOMBRE, 0, 1);
        }

        $total = PrestadorCalificacion::where('PROY_ID', $request->IdProyecto)->where('PRES_ID', $request->IdPrestador)->get();

        if(count($total) == 0){
            $total[0] = new PrestadorCalificacion();
            $total[0]->PRES_ID = $request->IdPrestador;
            $total[0]->PROY_ID = $request->IdProyecto;
        }

        $total[0]->PRES_CALIFICACION = $Puntuacion / count($valores);
        $total[0]->save();
    }
}
