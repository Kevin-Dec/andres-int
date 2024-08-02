<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportePlantaDsh extends Model
{
    use HasFactory;
    protected $table = "reporte_planta_tratamiento_dsh";
    protected $primaryKey = 'ID_REPORTE';
    public $timestamps = false;

}
