<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPresentacionMatpel extends Model
{
    use HasFactory;
    protected $table = 'tipo_presentacion_matpel';
    protected $primaryKey = 'ID_PRESENTACION';
    public $timestamps = false;
}
