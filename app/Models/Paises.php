<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paises extends Model
{
    use HasFactory;
    protected $table = 'pais';
    protected $primaryKey = 'PAIS_ID';
    protected $guarded = [];

    public function fromDateTime($value)
    {
        $fecha = Carbon::parse(parent::fromDateTime($value))->format('Y-m-d H:i:s');
        return Carbon::createFromFormat('Y-d-m H:i:s', $fecha);
    }

    public function departamentos(){
        //return $this->hasOne(Titular_Estado::class, 'TITU_ESTADO');
    }
}
