<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;




class Programacion implements FromCollection, WithHeadings, WithStyles,ShouldAutoSize{

    protected $datos;
    public function __construct($datos){
        $this->datos = $datos;
        
    }

    public function collection(){

        return $this->datos->get();

    }

    public function headings(): array{
        return [
            'COD PROGRAMACION',
            'GRUPO EVALUADOR',
            'TECNICO',
            'PROY_ID',
            'IDENTIFICADOR',
            'NUMERO_CORRELATIVO',
            'AÑO_IDENTIFICADOR',
            'NOMBRE_PROYECTO',
            'ACTIVIDAD PROGRAMADA',
            'FECHA_INICIO',
            'FECHA_FIN',
            'OBSERVACIONES',
            'CODIGO_ESTADO',
            'ESTADO'

        ];
    }

    public function styles(Worksheet $sheet){
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

}