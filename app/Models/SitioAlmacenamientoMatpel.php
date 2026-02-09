<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitioAlmacenamientoMatpel extends Model
{
    use HasFactory;
    protected $table = 'sitio_almacenamiento_matpel';
    protected $primaryKey = 'ID_SITIO';
    public $timestamps = false;
}
