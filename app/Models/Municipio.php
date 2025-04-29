<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;
    protected $table = "municipio"; 
    protected $primaryKey = 'MUNI_ID';
    public $incrementing = true;
    public $timestamps = false;
}
