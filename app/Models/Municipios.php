<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipios extends Model
{
    use HasFactory;
    protected $table = 'municipio';
    protected $guarded = [];
    protected $primaryKey = 'MUNI_ID';

    public function fromDateTime($value)
    {
        $fecha = Carbon::parse(parent::fromDateTime($value))->format('Y-m-d H:i:s');
        return Carbon::createFromFormat('Y-d-m H:i:s', $fecha);
    }

    public function departamentos(){
        return $this->hasOne(Departamentos::class, 'DEPA_ID','DEPA_ID');
    }
}
