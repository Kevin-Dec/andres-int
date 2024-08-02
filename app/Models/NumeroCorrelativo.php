<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NumeroCorrelativo extends Model
{
    use HasFactory;
    protected $table = 'numero_correlativo';
    protected $primaryKey = 'NUMC_ID'; 
    public $timestamps = false; 
}
