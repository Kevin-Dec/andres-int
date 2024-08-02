<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudFianza extends Model
{
    use HasFactory;
    protected $table = 'solicitud_fianza';
    protected $primaryKey = 'SOLF_ID';
    public $timestamps = false;
}
