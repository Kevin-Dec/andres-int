<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteCompuestoMercurio extends Model
{
    use HasFactory;
    protected $table = 'tramite_compuestoMercurio_matpel';
    protected $primaryKey = 'ID_MERCURIO';
    public $timestamps = false;
}
