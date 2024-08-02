<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    use HasFactory;
    protected $table = "evaluacion"; 
    protected $primaryKey = 'EVAL_ID';
    public $incrementing = true;
}
