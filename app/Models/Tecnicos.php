<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tecnicos extends Model
{
    use HasFactory;
    protected $table = 'tecnico';
    protected $primaryKey = 'TECN_ID';
    protected $guarded = [];

    public function usuarios(){
        return $this->hasOne(Usuario::class, 'USUA_ID', 'USUA_ID');
    }

    public function grupo_evaluador(){
        return $this->hasOne(Grupo_Evaluador::class, 'GRUE_ID', 'GRUE_ID');
    }

    public function scopedesde($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('TECP_FECHAASIGNACION', '>=', $date);
        }
    }

    public function scopehasta($query, $date)
    {
        if($date){
            $date = Carbon::createFromFormat('d/m/Y', $date);
            $query->whereDate('TECP_FECHAASIGNACION', '<=', $date);
        }
    }

    public function scopesearcht($query, $searcht)
    {
        return $query->where(function ($query) use ($searcht) {
            $query->where('TECN_ALIAS', 'like', "%{$searcht}%");
        });
    }
}
