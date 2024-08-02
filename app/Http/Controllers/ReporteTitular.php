<?php

namespace App\Http\Controllers;

use App\Http\LibreriaPDF\pdf;
use App\Models\Titular_Datos;
use App\Models\Titulares;
use App\Models\User;
use App\Models\Filter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use mysqli;

class ReporteTitular extends Controller
{   
    public function titulares(Request $request){
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $estado = trim($request->get('estado'));
        
        $data_req = Titulares::query()
        ->select('TITU_NOMBRE_CORTO','TITU_NIT','TITU_DIRECCION','FECHA_CREACION','TITD_TELEFONO','TITD_NOMBRE','TITD_APELLIDO','TIPT_NOMBRE',
                 'TITE_NOMBRE','MUNI_NOMBRE','DEPA_NOMBRE')
                 ->join('titular_estado', 'titular_estado.TITE_ID','titular.TITE_ID')
                 ->join('titular_datos','titular_datos.TITU_ID','titular.TITU_ID')
                 ->join('tipo_titular','tipo_titular.TIPT_ID','titular.TIPE_ID')
                 ->join('municipio','municipio.MUNI_ID','titular.MUNI_ID')
                 ->join('departamento','departamento.DEPA_ID','municipio.DEPA_ID')
                 ->where('titular_datos.TITDA_ID', '1')
                 ->from($from)
                 ->to($to)
                 ->estado($estado)->get();

        if($request->from > 0 && $request->to > 0){
            $from = $request->from;
            $to = $request->to;
            $estado = $request->estado;
            
            $verFrom = $from;
            $verTo = $to;
            $verEstado = $estado;
        }else{
            $from = $request->from;
            $to = $request->to;
            $estado = $request->estado;

            $verFrom = '__/__/___';
            $verTo = '__/__/___';
            $verEstado = '-------------------';
        }

        $pdf = new pdf();
        $pdf->SetMargins(10,20,10,10);
        $pdf->AddPage();
        $imagen = 'images/ministerio.png';

        $pdf->Image($imagen,5,0,30,0,'PNG');

        $width_cell=array(10,37,23,30,19,37,15,20);

        $pdf->SetFont('arial','B',14);
        $pdf->SetY(3);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,utf8_decode('Sistema de Evaluación Ambiental'),0,0,'C');

        $pdf->SetFont('arial','B',11);
        $pdf->SetY(8);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte de Titulares',0,0,'C');
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(83, $pdf->GetY() + 5, 126, $pdf->GetY() + 5);
        $pdf->Ln();

        $pdf->SetFont('arial','B',8);
        $pdf->SetY(13);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte al'.' '.date('d-m-Y'),0,0,'C');
        $pdf->Ln(0);

        $pdf->Cell(0,5,'Estado: '.$verEstado, 0,0,'R');
        $pdf->Ln();

        $pdf->Cell(0,5,'Desde: '.$verFrom.' '.'Hasta: '.$verTo, 0,0,'R');

        $pdf->SetDrawColor(166, 166, 166);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(11,25,199,25);

        $pdf->SetTextColor(16, 87, 97);
        $pdf->Ln(8.1);

        $pdf->SetFontSize(9);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(40,40,40);
        $pdf->SetDrawColor(16, 87, 97);        
        $pdf->Cell($width_cell[0],2,utf8_decode('N°'),0,0,'C',1);
        $pdf->Cell($width_cell[1],2,'Nombre Titular',0,0,'C',1);
        $pdf->Cell($width_cell[2],2,'Doc. de Identidad',0,0,'C',1);
        $pdf->Cell($width_cell[3],2,utf8_decode('Dirección'),0,0,'C',1);
        $pdf->Cell($width_cell[4],2,'Contacto',0,0,'C',1);
        $pdf->Cell($width_cell[5],2,'Creado',0,0,'C',1);
        $pdf->Cell($width_cell[6],2,'Fecha',0,0,'C',1);
        $pdf->Cell($width_cell[7],2,'Estado',0,0,'C',1);
        
        $pdf->SetDrawColor(166, 166, 166);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(11,29,199,29);

        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2.5);

        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('Arial', '', 6.7);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(40,40,40);
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->Ln(2.5);

        $i = 1;
        $N_Dat = '--';
        foreach($data_req as $dat)
        {
            $pdf->Cell($width_cell[0],2.3,$i,0,0,'C',1);
            $pdf->Cell($width_cell[1],2.3,utf8_decode($dat->TITU_NOMBRE_CORTO), 0,0,'L',1);
            $pdf->Cell($width_cell[2],2.3,utf8_decode($dat->TITU_NIT) ?? $N_Dat, 0,0,'L',1);
            $pdf->Cell($width_cell[3],2.3,utf8_decode($dat->MUNI_NOMBRE).', '.utf8_decode($dat->DEPA_NOMBRE) ?? $N_Dat, 0,0,'L',1);
            $pdf->Cell($width_cell[4],2.3,utf8_decode($dat->TITD_TELEFONO) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[5],4,utf8_decode($dat->TITD_NOMBRE)." ".utf8_decode($dat->TITD_APELLIDO) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[6],4,date('d/m/Y', strtotime($dat->FECHA_CREACION)) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[7],2.3,utf8_decode( $dat->TITE_NOMBRE ?? $N_Dat),0,0,'C',1);

            $pdf->Ln(4);
            $i++;
        }
        $pdf->Output();
        exit();
    }

    public function modal(Request $request){
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $estado = trim($request->get('estado'));

        $data_req = Titulares::query()
        ->select('TITU_NOMBRE_CORTO','TITU_NIT','TITU_DIRECCION','FECHA_CREACION','TITD_TELEFONO','TITD_NOMBRE','TITD_APELLIDO','TIPT_NOMBRE',
                 'TITE_NOMBRE','MUNI_NOMBRE','DEPA_NOMBRE')
                 ->join('titular_estado', 'titular_estado.TITE_ID','titular.TITE_ID')
                 ->join('titular_datos','titular_datos.TITU_ID','titular.TITU_ID')
                 ->join('tipo_titular','tipo_titular.TIPT_ID','titular.TIPE_ID')
                 ->join('municipio','municipio.MUNI_ID','titular.MUNI_ID')
                 ->join('departamento','departamento.DEPA_ID','municipio.DEPA_ID')
                 ->from($from)
                 ->to($to)
                 ->estado($estado)
                ->paginate(100);

        return view('main.reportetitular.modal', [
            'view' => 'index',
            'data_req' => $data_req,
        ]);  
    }
}