<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fondo extends Model
{
    protected $table = 'fondo';
    protected $primaryKey = 'FOND_ID'; 
    use HasFactory;
}
