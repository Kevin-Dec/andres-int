<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titulares extends Model
{
    use HasFactory;
    protected $table = 'titular';
    protected $primaryKey = 'TITU_ID';
    protected $guarded = [];
    public $timestamps = false;

    public function estado(){
        return $this->hasOne(Titular_Estado::class, 'TITE_ID', 'TITE_ID');
    }

    public function usuario(){
        return $this->hasOne(Usuario::class, 'USUA_ID', 'USUA_CREACION');
    }

    public function municipios(){
        return $this->hasOne(Municipios::class, 'MUNI_ID', 'MUNI_ID');
    }

    public function departamentos(){
        return $this->hasOne(Departamentos::class, 'DEPA_ID', 'DEPA_ID');
    }

    public function titular_datos(){
        return $this->hasMany(Titular_Datos::class, 'TITU_ID', 'TITU_ID');
    }

    public function tipo_titular(){
        return $this->hasOne(Tipo_Titular::class, 'TIPT_ID', 'TIPE_ID');
    }

    public function relacion_titular(){
        return $this->hasOne(Titular_Relacion::class, 'RELT_ID', 'RELT_ID');
    }

    public function scopefrom($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('FECHA_CREACION', '>=', $date);
        }
    }

    public function scopeto($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('FECHA_CREACION', '<=', $date);
        }
    }

    public function scopeestado($query, $estado)
    {
        if (in_array($estado, ['Registrado','Validado','Inválidado','Modificado','Eliminado','Migrada','Registro Interno'])) {
            return $query->where('TITE_NOMBRE', $estado);
        }
    }
}
