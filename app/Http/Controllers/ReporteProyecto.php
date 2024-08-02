<?php

namespace App\Http\Controllers;

use App\Http\LibreriaPDF\pdf;
use App\Models\Categorizacion;
use App\Models\Filter;
use App\Models\Proyecto;
use App\Models\Titular_Estado;
use Facade\FlareClient\Stacktrace\File;
use Illuminate\Http\Request;

class ReporteProyecto extends Controller
{
    //Reporte
    public function proyectos(Request $request){
        $start = trim($request->get('start'));
        $end = trim($request->get('end'));
        $estadop = trim($request->get('estadop'));

        $data_req = Proyecto::select('PROY_ID','PROY_NOMBRE','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','SECT_NOMBRE','CATE_NOMBRE','ESTP_NOMBRE',
                'PROY_MONTO', 'PROY_FCREACION','PROY_DESCRIPCION','DEPA_NOMBRE','MUNI_NOMBRE','PROY_DIRECCION','PROY_UBICACION','TITU_NOMBRE')
                ->join('titular', 'titular.TITU_ID', '=', 'proyecto.TITU_ID')
                ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
                ->join('sector','sector.SECT_ID','proyecto.SECT_ID')
                ->join('municipio','municipio.MUNI_ID','proyecto.MUNI_ID')
                ->join('departamento','departamento.DEPA_ID','municipio.DEPA_ID')
                ->join('estado_proyecto','estado_proyecto.ESTP_ID','proyecto.ESTP_ID')
                ->start($start)
                ->end($end)
                ->estadop($estadop)->get();

        if($request->start > 0 && $request->end > 0){
            $start = $request->start;
            $end = $request->end;
            $estado = $request->estado;
            
            $verStart = $start;
            $verEnd = $end;
            $verEstado = $estado;
        }else{
            $start = $request->start;
            $end = $request->end;
            $estado = $request->estado;

            $verStart = '__/__/___';
            $verEnd = '__/__/___';
            $verEstado = '-------------------';
        }

        $pdf = new pdf();
        $pdf->SetMargins(10,20,10,10);
        $pdf->AddPage();
        $imagen = 'images/ministerio.png';

        $pdf->Image($imagen,5,0,30,0,'PNG');

        $width_cell=array(8,49,39,13,12,38,13,17);

        $pdf->SetFont('arial','B',14);
        $pdf->SetY(3);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,utf8_decode('Sistema de Evaluación Ambiental'),0,0,'C');

        $pdf->SetFont('arial','B',11);
        $pdf->SetY(8);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte de Proyectos',0,0,'C');
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(83, $pdf->GetY() + 5, 127, $pdf->GetY() + 5);
        $pdf->Ln();

        $pdf->SetFont('arial','B',8);
        $pdf->SetY(13);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Creado el'.' '.date('d-m-Y'),0,0,'C');
        $pdf->Ln(0);

        $pdf->Cell(0,5,'Estado: '.$verEstado, 0,0,'R');
        $pdf->Ln();

        $pdf->Cell(0,5,'Desde: '.$verStart.' '.'Hasta: '.$verEnd, 0,0,'R');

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
        $pdf->Cell($width_cell[1],2,'Proyecto',0,0,'C',1);
        $pdf->Cell($width_cell[2],2,'Titular',0,0,'C',1);
        $pdf->Cell($width_cell[3],2,'Fecha',0,0,'C',1);
        $pdf->Cell($width_cell[4],2,'Monto',0,0,'C',1);
        $pdf->Cell($width_cell[5],2,'Sector',0,0,'C',1);
        $pdf->Cell($width_cell[6],2,utf8_decode('Categoria'),0,0,'C',1);
        $pdf->Cell($width_cell[7],2,'Estado',0,0,'C',1);
        
        $pdf->SetDrawColor(166, 166, 166);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(11,29,199,29);

        $pdf->SetTextColor(0,0,0);
        $pdf->Ln(2);

        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('Arial', '', 6.5);
        $pdf->SetFillColor(255,255,255);
        $pdf->SetTextColor(40,40,40);
        $pdf->SetDrawColor(255, 255, 255);
        $pdf->Ln(2.5);

        $i = 1;
        $N_Dat = '--';
        foreach($data_req as $dat)
        {
            $pdf->Cell($width_cell[0],2.2,$i,0,0,'C',1);
            $pdf->Cell($width_cell[1],2.2,$dat->PROY_IDENTIFICADOR.'-'.$dat->PROY_ANIOIDENTIFICADOR.' '.utf8_decode($dat->PROY_NOMBRE) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[2],2.2,$dat->TITU_NOMBRE, 0,0,'L',1);
            $pdf->Cell($width_cell[3],2.2,date('d/m/Y', strtotime($dat->PROY_FCREACION)), 0,0,'L',1);
            $pdf->Cell($width_cell[4],2.2,utf8_decode($dat->PROY_MONTO ?? $N_Dat) ?? $N_Dat, 0,0,'R',1);
            $pdf->Cell($width_cell[5],2.2,utf8_decode($dat->SECT_NOMBRE) ?? $N_Dat,0,0,'L',1);
            $pdf->Cell($width_cell[6],2.2,utf8_decode($dat->CATE_NOMBRE) ?? $N_Dat,0,0,'C',1);
            $pdf->Cell($width_cell[7],2.2,utf8_decode($dat->ESTP_NOMBRE ?? $N_Dat) ?? $N_Dat,0,0,'C',1);

            $pdf->Ln(4);
            $i++;
        }

        $pdf->Output();
        exit();

    }

    public function modal(Request $request){
        $start   = trim($request->get('start'));
        $end   = trim($request->get('end'));
        $estadop = trim($request->get('estadop'));

        $data_req = Proyecto::select('PROY_ID','PROY_NOMBRE','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','SECT_NOMBRE','CATE_NOMBRE','ESTP_NOMBRE',
                'PROY_MONTO', 'PROY_FCREACION','PROY_DESCRIPCION','DEPA_NOMBRE','MUNI_NOMBRE','PROY_DIRECCION','PROY_UBICACION','TITU_NOMBRE')
                ->join('titular', 'titular.TITU_ID', '=', 'proyecto.TITU_ID')
                ->join('categorizacion','categorizacion.CATE_ID','proyecto.CATE_ID')
                ->join('sector','sector.SECT_ID','proyecto.SECT_ID')
                ->join('municipio','municipio.MUNI_ID','proyecto.MUNI_ID')
                ->join('departamento','departamento.DEPA_ID','municipio.DEPA_ID')
                ->join('estado_proyecto','estado_proyecto.ESTP_ID','proyecto.ESTP_ID')
                ->start($start)
                ->end($end)
                ->estadop($estadop)
                ->paginate(100);

        return view('main.reporteproyecto.modal', [
            'view' => 'index',
            'data_req' => $data_req,
        ]);

    }
}