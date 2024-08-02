<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Departamentos extends Model
{
    use HasFactory;
    protected $table = 'departamento';
    protected $guarded = [];
    protected $primaryKey = 'DEPA_ID';

    public function fromDateTime($value)
    {
        $fecha = Carbon::parse(parent::fromDateTime($value))->format('Y-m-d H:i:s');
        return Carbon::createFromFormat('Y-d-m H:i:s', $fecha);
    }

    public function paises(){
        return $this->hasOne(Paises::class, 'PAIS_ID','PAIS_ID');
    }
}
