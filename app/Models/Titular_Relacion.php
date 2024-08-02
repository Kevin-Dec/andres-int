<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titular_Relacion extends Model
{
    use HasFactory;
    protected $table = 'relacion_titular';
    protected $primaryKey = 'RELT_ID';
    protected $guarded = [];
}
