<?php

namespace App\Exports;

use App\Models\DatosSeaIntegrado;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CargaTrabajoExport implements FromView
{
    private $palabra;

    function __construct($palabra) {
        $this->palabra = "%$palabra%";
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function view() : View
    {
        $Info = DatosSeaIntegrado::where('TECNICO_ACTIVO', 1)
            ->where('ESTADO_GENERAL', 'En proceso de evaluación');

        if($this->palabra != '%%'){
            $Info = $Info->where(function($query){
                $query->where('PROYECTO', 'like', $this->palabra)
                ->orwhere('TITULAR', 'like',$this->palabra)
                ->orwhere('TECNICO', 'like', $this->palabra)
                ->orwhere('IDENTIFICADOR', $this->palabra);
            });
        }

        $Info = $Info->get();

        return view('main.carga-trabajo.view-excel', ['Info' => $Info, 'palabra' => $this->palabra]);
    }
}
