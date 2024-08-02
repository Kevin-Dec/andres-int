<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormatoCorreo extends Model
{
    use HasFactory;
    protected $table = 'formato_correo';
    protected $primaryKey = 'FORC_ID'; 
}
