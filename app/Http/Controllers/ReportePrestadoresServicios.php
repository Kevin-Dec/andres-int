<?php

namespace App\Http\Controllers;

use App\Http\LibreriaPDF\pdf;
use App\Models\Filter;
use App\Models\PrestadorProyecto;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportePrestadoresServicios extends Controller
{
    public function prestadores(Request $request)
    {
        $inicio = trim($request->get('inicio'));
        $fin = trim($request->get('fin'));
        $search = trim($request->get('search'));
        $departamento = trim($request->get('departamento'));

        $data_req = PrestadorProyecto::query()
        ->join('proyecto','proyecto.PROY_ID', 'prestador_proyecto.PROY_ID')
        ->join('prestadores_servicios_ambientales','prestadores_servicios_ambientales.id','prestador_proyecto.ID_PRESTADOR')
        ->join('departamento','departamento.DEPA_ID','proyecto.DEPA_ID')
        ->join('tipo_titular','tipo_titular.TIPT_ID','prestadores_servicios_ambientales.TPERSONA')
        ->join('usuario','usuario.USUA_ID','prestadores_servicios_ambientales.USUARIO')
        ->selectRaw('id,NOMBRE,TIPT_NOMBRE,DEPA_NOMBRE,FECHA_INGRESO,USUA_ACTIVO,count(proyecto.PROY_ID) as CantProyecto')
        ->orderBy('FECHA_INGRESO', 'asc')
        ->groupBy('prestadores_servicios_ambientales.NOMBRE')
        ->inicio($inicio)
        ->fin($fin)
        ->search($search)
        ->departamento($departamento)->get();

        if($request->inicio > 0 && $request->fin > 0){
            $start = $request->inicio;
            $end = $request->fin;
            
            $verStart = $start;
            $verEnd = $end;
        }else{
            $start = $request->inicio;
            $end = $request->fin;

            $verStart = '__/__/___';
            $verEnd = '__/__/___';
        }

        $pdf = new pdf();
        $pdf->SetMargins(10,20,10,10);
        $pdf->AddPage();
        $imagen = 'images/ministerio.png';

        $pdf->Image($imagen,5,0,30,0,'PNG');

        $width_cell=array(10,63,25,25,30,15,25);

        $pdf->SetFont('arial','B',14);
        $pdf->SetY(3);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,utf8_decode('Sistema de Evaluación Ambiental'),0,0,'C');

        $pdf->SetFont('arial','B',11);
        $pdf->SetY(8);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte de Prestadores de Servicios',0,0,'C');
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(69, $pdf->GetY() + 5, 141, $pdf->GetY() + 5);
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
        $pdf->Cell($width_cell[2],2,'Tipo',0,0,'C',1);
        $pdf->Cell($width_cell[3],2,'Departamento',0,0,'C',1);
        $pdf->Cell($width_cell[4],2,'Fecha',0,0,'C',1);
        $pdf->Cell($width_cell[5],2,'Estado',0,0,'C',1);
        $pdf->Cell($width_cell[6],2,'Proyecto',0,0,'C',1);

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
        $pdf->Ln(2.5);

        $i = 1;
        $N_Dat = '--';
        foreach($data_req as $dat)
        {
            if($dat->USUA_ACTIVO == 1){
                $dat->USUA_ACTIVO = 'Activo';       
            }else if($dat->USUA_ACTIVO == 0){
                $dat->USUA_ACTIVO = '';
            }
            
            $pdf->Cell($width_cell[0],4,$i,0,0,'C',1);
            $pdf->Cell($width_cell[1],4,utf8_decode($dat->NOMBRE) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[2],4,utf8_decode($dat->TIPT_NOMBRE) ?? $N_Dat, 0,0,'C',1);
            $pdf->Cell($width_cell[3],4,utf8_decode($dat->DEPA_NOMBRE), 0,0,'C',1);
            $pdf->Cell($width_cell[4],4,date('d/m/Y', strtotime($dat->FECHA_INGRESO)) ?? $N_Dat,0,0,'C',1);
            $pdf->Cell($width_cell[5],4,$dat->USUA_ACTIVO,0,0,'C',1);
            $pdf->Cell($width_cell[6],4,$dat->CantProyecto ?? $N_Dat,0,0,'C',1);
            
            $pdf->Ln(4);            
            $i++;
        }

        $pdf->Output();
        exit();
    }

    public function modal(Request $request)
    {
        $inicio = trim($request->get('inicio'));
        $fin = trim($request->get('fin'));
        $search = trim($request->get('search'));
        $departamento = trim($request->get('departamento'));

        $data_req = PrestadorProyecto::query()
        ->join('proyecto','proyecto.PROY_ID', 'prestador_proyecto.PROY_ID')
        ->join('prestadores_servicios_ambientales','prestadores_servicios_ambientales.id','prestador_proyecto.ID_PRESTADOR')
        ->join('departamento','departamento.DEPA_ID','proyecto.DEPA_ID')
        ->join('tipo_titular','tipo_titular.TIPT_ID','prestadores_servicios_ambientales.TPERSONA')
        ->join('usuario','usuario.USUA_ID','prestadores_servicios_ambientales.USUARIO')
        ->selectRaw('id,NOMBRE,TIPT_NOMBRE,DEPA_NOMBRE,FECHA_INGRESO,USUA_ACTIVO,count(proyecto.PROY_ID) as CantProyecto')
        ->orderBy('FECHA_INGRESO', 'asc')
        ->groupBy('prestadores_servicios_ambientales.NOMBRE')
        ->inicio($inicio)
        ->fin($fin)
        ->search($search)
        ->departamento($departamento)
        ->paginate(100);

        return view('main.reportes.prestadores', [
            'view' => 'index',
            'data_req' => $data_req,
        ]);
    }
}
