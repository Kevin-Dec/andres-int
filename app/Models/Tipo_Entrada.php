<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo_Entrada extends Model
{
    use HasFactory;
    protected $table = 'tipo_entrada';
    protected $primaryKey = 'TIPE_ID';    
    public $timestamps = false; 
}
