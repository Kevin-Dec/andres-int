<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TecnicoProyecto extends Model
{
    use HasFactory;
    protected $table = 'tecnico_proyecto';
    protected $primaryKey = 'TECP_ID';

    
}
