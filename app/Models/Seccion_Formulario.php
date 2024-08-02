<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seccion_Formulario extends Model
{
    use HasFactory;
    protected $table = 'seccion_formulario';
    protected $primaryKey = 'SECF_ID';    
    public $timestamps = false; 
}
