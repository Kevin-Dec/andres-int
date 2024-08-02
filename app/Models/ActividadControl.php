<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadControl extends Model
{
    use HasFactory;
    protected $table = 'actividad_control';
    protected $primaryKey = 'ACTC_ID';
    public $timestamps = false; 
}
