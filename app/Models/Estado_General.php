<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado_General extends Model
{
    use HasFactory;
    protected $table = 'estado_general';
    protected $primaryKey = 'ESTG_ID';  
}