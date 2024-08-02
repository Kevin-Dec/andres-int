<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CambiosProyecto extends Model
{
    use HasFactory;
    protected $table = 'cambios_proyecto';
    protected $primaryKey = 'CAMP_ID'; 
    public $timestamps = false; 
}
