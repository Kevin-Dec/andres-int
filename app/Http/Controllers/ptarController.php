<?php
namespace App\Http\Controllers;
use Excel;
use App\Models\ReportePlantaDsh;
use App\Exports\ResultadoPtarExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;


class ptarController extends Controller {

    public function index(){
        $data_req = $this->GetRegistros();
        return view('main.ptars.index',compact('data_req'));
    }

    public function buscador($busqueda = ''){
        $query = $busqueda;
        $data_req = $this->GetRegistros($query);
        return view('main.ptars.data', compact('data_req'));
    }

    public function GetRegistros($query= ''){

        $data = ReportePlantaDsh::where('ID_REPORTE','>',0)->select('NOMBRE_PLANTA','NOMBRE_TITULAR','NOMBRE_REPORTA','TIPO_PLANTA','ID_REPORTE', 'APELLIDO_TITULAR','DIRECCION','IDENTIFICADOR','FECHA_MUESTREO','RESULTADO_ANALISIS','APELLIDO_REPORTA','EMAIL_REPORTA','TELEFONO_REPORTA')
        ->orderBy('ID_REPORTE', 'desc');
        if($query){
           $data = $data->where('NOMBRE_PLANTA', 'LIKE',"%$query%")
            ->orWhere('NOMBRE_TITULAR', 'LIKE',"%$query%")->orWhere('NOMBRE_REPORTA', 'LIKE',"%$query%")->orWhere('TIPO_PLANTA', 'LIKE',"%$query%");
        }

        return $data->paginate(10)->withPath(route('resultadosptar.buscador', [$query]));
    }

    public function verResultado($idReporte) {

        $resultado = ReportePlantaDsh::where('ID_REPORTE',$idReporte)->first();

        //$urlArchivo = Storage::disk('s3')->temporaryUrl( "REPORTES_DSH_PTARS$resultado->RESULTADO_ANALISIS",'+20 minutes');
        $urlArchivo =  obtenerDocumentoBucketGoogle("REPORTES_DSH_PTARS$resultado->RESULTADO_ANALISIS");


        return Redirect::to($urlArchivo);

    }


    public function ExportarExcel($palabra = ''){
        return Excel::download(new ResultadoPtarExport($palabra), 'resultados-reportes.xlsx');
    }

    public function getVares() {

        return view('main.utilitarios.vares');
    }


}
