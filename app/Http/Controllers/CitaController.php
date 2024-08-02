<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Recurso;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index(){
        $Fecha = date('Y-m-d');        
        return view('main.citas.index', compact('Fecha'));
    }

    public function GetEventos(){

        $Fecha = date('Y-m-d');    
        $Result = Cita::select('id','title', 'start', 'end','allDay')->get();
        $Result[] = array('id' => 0, 'start' => '0001-01-01', 'end' => $Fecha, 'overlap' => false, 'display' => 'background', 'color' => '#EDEBEB');
        return response()->json($Result);
    }

    public function ShowModal(Request $Data){

        $Info = array();
        $Edit = false;
        $FechaInicio = $FechaFin = $HoraInicio = $HoraFin = '';
        if($Data->Id != 0){
            $Edit = true;
            $Info = Cita::find($Data->Id);
            $Horario = explode(' ', $Info->start);
            $HoraInicio = $Horario[1];
            $FechaInicio = $Horario[0];
            $Horario1 = explode(' ', $Info->end);
            $HoraFin = $Horario1[1];
            $FechaFin = $Horario1[0];
        }else{
            $FechaInicio = $Data->FechaInicio;
            $FechaFin = $Data->FechaFin;
            $HoraInicio = $HoraFin = date('H:i:s');
        }

        $Etiquetas = ['0' => 'Ninguno', '1' => 'Importante' , '2' => 'Trabajo', '3' => 'Particular', '4' => 'Vacaciones', '5' => 'Requiere asistencia',
        '6' => 'Requiere viajar', '7' => 'Requiere preparación', '8' => 'Cumpleaños','9' => 'Aniversario', '10' => 'Llmada teléfonica'];

        $TiposHora = ['0' => 'Libre', '1' => 'Provisional', '2' => 'Ocupado', '3' => 'Fuera de oficina', '4' => 'Working elsewhere'];

        $Recursos = Recurso::all();
        return view('main.citas.modal', compact('Recursos','Info','Edit','FechaInicio','FechaFin','HoraInicio','HoraFin','TiposHora', 'Etiquetas'));
    }

    public function AgregarCita(Request $Data){
        $Cita = new Cita();
        return $this->SaveData($Cita, $Data);
    }

    private function SaveData($Cita, $Data){

        $Cita->start = $Data->FInicio . ' ' . $Data->HInicio;
        $Cita->end = $Data->FFinal . ' ' . $Data->HFinal;
        $Cita->allDay = ( $Data->TodoElDia== 'on' ? 1 : 0);
        $Cita->title = $Data->Asunto;
        $Cita->CITA_UBICACION = $Data->Ubicacion;
        $Cita->CITA_LABEL = $Data->Etiqueta;
        $Cita->CITA_STATUS = $Data->TipoHora;
        $Cita->ResourceID = $Data->Recurso;
        $Cita->CITA_DESCRIPCION = $Data->Descripcion;
        $Cita->save();
        return '00';
    }

    public function EditarCita(Request $Data){
        $Cita = Cita::find($Data->Id);
        return $this->SaveData($Cita, $Data);
    }

    public function EliminarCita(Request $Data){
        Cita::find($Data->Id)->delete();
        return '00';
    }


    public function NuevoHorario(Request $Data){
        $Cita = Cita::where('id', $Data->Id)->first();        
        $Cita->allDay = $Data->allDay == 'true' ? 1 : 0;
        $Cita->start = str_replace(['T','.000Z'], [' ',''], $Data->Inicio);
        $Cita->end = $Data->allDay == 'true' ? date( 'Y-m-d', strtotime('Tomorrow')) : str_replace(['T','.000Z'], [' ',''], $Data->Fin);
        $Cita->save();
        return '00';
    }
}
