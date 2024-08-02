<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oficina extends Model
{
    use HasFactory;
    protected $table = 'oficinas';
    protected $primaryKey = 'OFIC_ID';
    protected $guarded = [];

    public function municipios(){
        return $this->hasOne(Municipios::class, 'MUNI_ID','MUNI_ID');
    }
}
