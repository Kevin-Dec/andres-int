<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo_Evaluador extends Model
{
    use HasFactory;
    protected $table = 'grupo_evaluador';
    protected $guarded = [];
    protected $primaryKey = 'GRUE_ID';
    public $timestamps = false;
}
