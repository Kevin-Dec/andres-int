<?php

namespace App\Http\Controllers;

use App\Http\LibreriaPDF\pdf;
use App\Models\Filter;
use App\Models\TecnicoProyecto;
use App\Models\Tecnicos;
use Illuminate\Http\Request;

class ReporteTecnicos extends Controller
{
    public function tecnicos(Request $request)
    {
        $desde = trim($request->get('desde'));
        $hasta = trim($request->get('hasta'));
        $searcht = trim($request->get('searcht'));

        $data_req = Tecnicos::query()
        ->join('tecnico_proyecto', 'tecnico_proyecto.TECN_ID', 'tecnico.TECN_ID')
        ->join('grupo_evaluador', 'grupo_evaluador.GRUE_ID', 'tecnico.GRUE_ID')
        ->join('evaluacion', 'evaluacion.EVAL_ID', 'tecnico_proyecto.EVAL_ID')
        ->join('proyecto', 'proyecto.PROY_ID', 'evaluacion.PROY_ID')
        ->selectRaw('tecnico.*,GRUE_NOMBRE,tecnico_proyecto.TECP_FECHAASIGNACION, COUNT(proyecto.PROY_ID) as Cantidad')
        ->orderBy('TECP_FECHAASIGNACION', 'desc')
        ->groupBy('tecnico.TECN_ALIAS')
        ->desde($desde)
        ->hasta($hasta)
        ->searcht($searcht)->get();

        if($request->desde > 0 && $request->hasta > 0){
            $start = $request->desde;
            $end = $request->hasta;
            
            $verStart = $start;
            $verEnd = $end;
        }else{
            $start = $request->desde;
            $end = $request->hasta;

            $verStart = '__/__/___';
            $verEnd = '__/__/___';
        }
        
        $pdf = new pdf();
        $pdf->SetMargins(10,20,10,10);
        $pdf->AddPage();
        $imagen = 'images/ministerio.png';

        $pdf->Image($imagen,5,0,30,0,'PNG');

        $width_cell=array(10,42,83,15,17,22);

        $pdf->SetFont('arial','B',14);
        $pdf->SetY(3);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,utf8_decode('Sistema de Evaluación Ambiental'),0,0,'C');

        $pdf->SetFont('arial','B',11);
        $pdf->SetY(8);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte de Tecnicos',0,0,'C');
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(84, $pdf->GetY() + 5, 126, $pdf->GetY() + 5);
        $pdf->Ln();

        $pdf->SetFont('arial','B',8);
        $pdf->SetY(13);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Creado el'.' '.date('d-m-Y'),0,0,'C');
        $pdf->Ln(0);

        $pdf->Cell(0,5,'Desde: '.$verStart.' '.'Hasta: '.$verEnd, 0,0,'R');

        $pdf->SetDrawColor(166, 166, 166);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(11,24,199,24);

        $pdf->SetTextColor(16, 87, 97);
        $pdf->Ln(8.1);

        $pdf->SetFontSize(9);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(40,40,40);
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->Cell($width_cell[0],2,utf8_decode('N°'),0,0,'C',1);
        $pdf->Cell($width_cell[1],2,'Nombre',0,0,'C',1);
        $pdf->Cell($width_cell[2],2,'Grupo',0,0,'C',1);
        $pdf->Cell($width_cell[3],2,'Supervisor',0,0,'C',1);
        $pdf->Cell($width_cell[4],2,'Proyecto',0,0,'C',1);
        $pdf->Cell($width_cell[5],2,utf8_decode('Fecha Creación'),0,0,'C',1);

        $pdf->SetDrawColor(166, 166, 166);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(11,20,199,20);

        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2);

        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('Arial', '', 6.7);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(40,40,40);
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->Ln(2);


        $i = 1;
        $N_Dat = '--';
        foreach($data_req as $dat)
        {
            $pdf->Cell($width_cell[0],4,$dat->TECN_ID,0,0,'C',1);
            $pdf->Cell($width_cell[1],4,utf8_decode($dat->TECN_ALIAS) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[2],4,utf8_decode($dat->GRUE_NOMBRE) ?? $N_Dat, 0,0,'L',1);
            $pdf->Cell($width_cell[3],4,$dat->SUPE_ID, 0,0,'C',1);
            $pdf->Cell($width_cell[4],4,$dat->Cantidad ?? $N_Dat,0,0,'C',1);
            $pdf->Cell($width_cell[5],4,date('d/m/Y', strtotime($dat->TECP_FECHAASIGNACION)) ?? $N_Dat,0,0,'C',1);
            
            $pdf->Ln(4);            
            $i++;
        }

        $pdf->Output();
        exit();
    }

    public function modal(Request $request)
    {   
        $desde = trim($request->get('desde'));
        $hasta = trim($request->get('hasta'));
        $searcht = trim($request->get('searcht'));

        $data_req = Tecnicos::query()
        ->join('tecnico_proyecto', 'tecnico_proyecto.TECN_ID', 'tecnico.TECN_ID')
        ->join('grupo_evaluador', 'tecnico.GRUE_ID', 'grupo_evaluador.GRUE_ID')
        ->select('tecnico.*','GRUE_NOMBRE','tecnico_proyecto.TECP_FECHAASIGNACION')
        ->where('TECN_ACTIVO','1')->orderBy('TECP_FECHAASIGNACION', 'desc')
        ->groupBy('tecnico.TECN_ALIAS')
        ->desde($desde)
        ->hasta($hasta)
        ->searcht($searcht)->paginate(100);

        return view('main.reportes.tecnicos', [
            'view' => 'index',
            'data_req' => $data_req,
        ]);
    }
}
