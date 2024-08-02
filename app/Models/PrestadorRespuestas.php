<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestadorRespuestas extends Model
{
    use HasFactory;
    protected $table = 'prestador_respuestas';
    protected $primarykey = 'PRER_ID';
    public $timestamps = false;
}
