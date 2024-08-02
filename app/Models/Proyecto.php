<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;
    protected $table = 'proyecto';
    protected $primaryKey = 'PROY_ID';
    protected $guarded = [];
    public $timestamps = false;

    public function titulares(){
        return $this->hasOne(Titulares::class, 'TITU_ID', 'TITU_ID');
    }

    public function estado_general(){
        return $this->hasOne(Estado_General::class, 'ESTG_ID', 'TITU_ID');
    }

    public function actividades(){
        return $this->hasOne(Actividad::class, 'ACTI_ID', 'ACTI_ID')->latest('ACTI_ID','desc');
    }

    public function categorizacion(){
        return $this->hasOne(Categorizacion::class, 'CATE_ID', 'CATE_ID');
    }

    public function scopestart($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            return $query->whereDate('PROY_FCREACION', '>=', $date);
        }
        
    }

    public function scopeend($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            return $query->whereDate('PROY_FCREACION', '<=', $date);
        }
        
    }

    public function scopeestadop($query, $estadop)
    {
        if (in_array($estadop, ['En Evaluacion'])) {
            return $query->where('ESTP_NOMBRE', $estadop);
        }   
    }
}