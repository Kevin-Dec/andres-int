<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo_Actividad extends Model
{
    use HasFactory;
    protected $table = 'actividad_tipo';
    protected $primaryKey = 'ACTT_ID';
    protected $guarded = [];
}
