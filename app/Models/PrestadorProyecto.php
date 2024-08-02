<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestadorProyecto extends Model
{
    use HasFactory;
    protected $table = 'prestador_proyecto';
    protected $primaryKey = 'PROY_ID';
    public $timestamps = false;

    public function scopeinicio($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('FECHA_INGRESO', '>=', $date);
        }
    }

    public function scopefin($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('FECHA_INGRESO', '<=', $date);
        }
    }

    public function scopesearch($query, $search)
    {
        return $query->where(function ($query) use ($search) {
            $query->where('NOMBRE', 'like', "%{$search}%");
        });
    }
    
    public function scopedepartamento($query, $departamento)
    {
        if (in_array($departamento, ['Ahuachapán','Cabañas','Chalatenango','Cuscatlán','La Libertad','La Paz','La Unión','Morazán','San Miguel','San Salvador','San Vicente','Santa Ana','Sonsonate','Usulután'])) {
            return $query->where('DEPA_NOMBRE', $departamento);
        }
    }
}
