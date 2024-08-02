<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo_Titular_Datos extends Model
{
    use HasFactory;
    protected $table = 'tipo_titular_datos';
    protected $primaryKey = 'TITDA_ID';
    protected $guarded = [];
    public $timestamps = false;
}
