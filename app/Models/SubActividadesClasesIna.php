<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubActividadesClasesIna extends Model{
    use HasFactory;
    protected $table = 'tabla_subactividades_ina';
    protected $primaryKey = 'ID_SUB_ACTIVIDAD';
    public $timestamps = false;
}
