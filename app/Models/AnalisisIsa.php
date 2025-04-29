<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalisisIsa extends Model{
    use HasFactory;
    protected $table = 'tabla_calculo_isa';
    protected $primaryKey = 'ID_CALCULO_ISA';
    public $timestamps = false;
}
