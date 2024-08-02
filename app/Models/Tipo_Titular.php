<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipo_Titular extends Model
{
    use HasFactory;
    protected $table = 'tipo_titular';
    protected $primaryKey = 'TIPT_ID';
    protected $guarded = [];
    public $timestamps = false;
}
