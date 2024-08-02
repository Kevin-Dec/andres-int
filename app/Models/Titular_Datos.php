<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titular_Datos extends Model
{
    use HasFactory;
    protected $table = 'titular_datos';
    protected $primaryKey = 'TITD_ID';
    protected $guarded = [];

    
    public function tipo_titular_datos(){
        return $this->hasOne(Tipo_Titular_Datos::class, 'TITDA_ID', 'TITDA_ID');
    }
}
