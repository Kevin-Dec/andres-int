<?php

namespace App\Http\Controllers;

use App\Http\LibreriaPDF\pdf;
use App\Models\Filter;
use App\Models\Proyecto;
use App\Models\TecnicoProyecto;
use App\Models\Tecnicos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Foreach_;

class ReporteEjecutivoProyecto extends Controller
{
    public function ejecutivo(Request $request)
    {
        $pdf = new pdf();
        $pdf->SetMargins(10,20,10,10);
        $pdf->AddPage();
        $imagen = 'images/ministerio.png';

        $pdf->Image($imagen,5,0,30,0,'PNG');

        $width_cell=array(10,40,60,25,30,15);

        $pdf->SetFont('arial','B',14);
        $pdf->SetY(3);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,utf8_decode('Sistema de Evaluación Ambiental'),0,0,'C');

        $pdf->SetFont('arial','B',11);
        $pdf->SetY(8);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Reporte Ejecutivo de Proyectos',0,0,'C');
        $pdf->SetDrawColor(16, 87, 97);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(74, $pdf->GetY() + 5, 136, $pdf->GetY() + 5);
        $pdf->Ln();

        $pdf->SetFont('arial','B',8);
        $pdf->SetY(13);
        $pdf->SetTextColor(16,87,97);
        $pdf->Cell(0,5,'Creado el'.' '.date('d-m-Y'),0,0,'C');
        $pdf->Ln(5);

        $pdf->Cell(0,5,'REGISTRO DE LOS ULTIMOS 6 MESES',0,0,'C');

        $pdf->Ln(0.5);

        //TARGETA 1
        $pdf->SetXY(30, 31);
        $pdf->SetFont('Arial','B',7);
        $pdf->SetDrawColor(237, 237, 240);

        $pdf->SetFillColor(249, 249, 251);//Fondo de celda
        $pdf->SetTextColor(106, 105, 105);
        $ejeX = 15;
        $ejeY = 30;

        $pdf->SetTopMargin(10);
        $pdf->RoundedRect($ejeX, $ejeY, 80, 85, 2, 'FD');
        $pdf->Cell(50,5, utf8_decode('PROYECTOS POR CATEGORIA'),0, 0 , 'C',0);
        $pdf->Ln(10);
        
        $data_req1 = DB::select('select c.CATE_NOMBRE as CATEGORIA,
        (select COUNT(PROY_ID) from proyecto p where p.CATE_ID = c.CATE_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month)) as Total
        from proyecto p, categorizacion c GROUP BY c.CATE_NOMBRE
        UNION select "TOTAL" as TOTAL,
        (select COUNT(PROY_ID) from proyecto p, categorizacion c where p.CATE_ID = c.CATE_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month))');

        //AQUI FOREACH
        foreach($data_req1 as $data){
            $pdf->SetX(30, 40);
            $pdf->Cell(5,5, $data->CATEGORIA,0, 0 , 'C');
            $pdf->SetLineWidth(0.3);
            $pdf->Line(15, $pdf->GetY() + 5, 95, $pdf->GetY() + 5);
            $pdf->Cell(45,5,$data->Total,0, 0 , 'R');
            $pdf->Ln(7.5);
        }

        //TARGETA 2
        $pdf->SetXY(110, 31);
        $pdf->SetFont('Arial','B',7);

        $pdf->SetFillColor(249, 249, 251);//Fondo de celda
        $pdf->SetTextColor(106, 105, 105);
        $ejeX = 114;
        $ejeY = 30;

        $pdf->RoundedRect($ejeX, $ejeY, 80,85, 2, 'FD');
        $pdf->Cell(0,5, utf8_decode('PROYECTOS POR DEPARTAMENTO'),0, 0 , 'C');
        $pdf->Ln(5.5);

        $data_req2 = DB::select('select d.DEPA_NOMBRE as DEPARTAMENTO,
        (select COUNT(PROY_ID) from proyecto p where p.DEPA_ID = d.DEPA_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month)) as Total
        from departamento d GROUP BY d.DEPA_NOMBRE
        UNION select "TOTAL" as TOTAL,
        (select COUNT(PROY_ID) from proyecto p, departamento d where p.DEPA_ID = d.DEPA_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month))');
        // modulo c 
        foreach($data_req2 as $data){
            if($data->Total >= 0){
                $pdf->SetX(120, 35);
                $pdf->Cell(23,5, utf8_decode($data->DEPARTAMENTO),0, 0 , 'L');
                $pdf->SetLineWidth(0.3);
                $pdf->Line(194, $pdf->GetY() + 5, 114, $pdf->GetY() + 5);
                $pdf->Cell(45,5,$data->Total,0, 0 , 'R');
                $pdf->Ln(4.8);
            }else{}
        }
        
        //TARGETA 3
        $pdf->SetXY(35, 136);
        $pdf->SetFont('Arial','B',7);
        
        $pdf->SetFillColor(249, 249, 251);//Fondo de celda
        $pdf->SetTextColor(106, 105, 105);
        $ejeX = 15;
        $ejeY = 135;

        $pdf->RoundedRect($ejeX, $ejeY, 80, 100, 2, 'FD');
        $pdf->Cell(40,5, utf8_decode('PROYECTOS POR TECNICO'),0, 0 , 'C');
        $pdf->Ln(10);
        
        $data_req3 = DB::select('select t.TECN_ALIAS as TECNICOS,
        (select COUNT(p.PROY_ID) from evaluacion e, proyecto p, tecnico_proyecto tp WHERE e.PROY_ID = p.PROY_ID and tp.EVAL_ID = e.EVAL_ID AND t.TECN_ID = tp.TECN_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month) and tp.TECP_ACTIVO = 1) as CantProyecto
        from tecnico t GROUP BY t.TECN_ALIAS
        UNION select "TOTAL" as TOTAL,
        (select COUNT(p.PROY_ID) from tecnico_proyecto tp, proyecto p, evaluacion e WHERE tp.EVAL_ID = e.EVAL_ID and e.PROY_ID = p.PROY_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month) and tp.TECP_ACTIVO = 1)');        

        //AQUI FOREACH
        foreach($data_req3 as $data){
            $pdf->SetX(18, 60);

            if($data->CantProyecto >= 1){
                $pdf->Cell(45,5, utf8_decode($data->TECNICOS),0, 0 , 'L');
                $pdf->SetLineWidth(0.3);
                $pdf->Line(15, $pdf->GetY() + 5, 95, $pdf->GetY() + 5);
                $pdf->Cell(29,5,$data->CantProyecto,0, 0 , 'R');    
                $pdf->Ln(4.8);
            }else{

            }
        }

        //TARGETA 4
        $pdf->SetXY(110, 136);
        $pdf->SetFont('Arial','B',7);
        $pdf->SetFillColor(249, 249, 251);//Fondo de celda
        $pdf->SetTextColor(106, 105, 105);
        $ejeX = 114;
        $ejeY = 135;

        $pdf->RoundedRect($ejeX, $ejeY, 80, 100, 2, 'FD');
        $pdf->Cell(0,5, utf8_decode('PROYECTOS POR PRESTADORES DE SERVICIOS'),0, 0 , 'C');
        $pdf->Ln(8);
        
        $data_req4 = DB::select('select ps.NOMBRE as NOMBRES, (select COUNT(p.PROY_ID) from proyecto p where p.PROY_ID = pp.PROY_ID and pp.ID_PRESTADOR = ps.id and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month)) as CantProyecto
        from prestadores_servicios_ambientales ps, prestador_proyecto pp union select "TOTAL" as TOTAL,
        (select COUNT(p.PROY_ID) from prestador_proyecto pp, proyecto p where p.PROY_ID = pp.PROY_ID and p.PROY_FCREACION >= DATE_SUB(NOW(), INTERVAL 6 month))');

        //AQUI FOREACH
        foreach($data_req4 as $data){
            $pdf->SetX(116, 60);
            if($data->CantProyecto >= 1){
                $pdf->Cell(50,5, utf8_decode($data->NOMBRES),0, 0 , 'L');
                $pdf->SetLineWidth(0.3);
                $pdf->Line(114, $pdf->GetY() + 5, 194, $pdf->GetY() + 5);
                $pdf->Cell(26,5,$data->CantProyecto,0, 0 , 'R');   
                $pdf->Ln(4.8);
            }else{

            }
        }

        $pdf->Output();
        exit();
    }

    public function modal(Request $request)
    {
        $start = trim($request->get('start'));
        $end = trim($request->get('end'));

        $data_req = Proyecto::query()
        ->select('PROY_FCREACION')
        ->start($start)
        ->end($end)
        ->paginate(100);

        return view('main.reportes.ejecutivo', [
            'view' => 'index',
            'data_req' => $data_req,
        ]);
    }
}
