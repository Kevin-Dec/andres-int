<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestadorServicios extends Model
{ 
    use HasFactory;
    protected $table = 'prestadores_servicios_ambientales';
    protected $primaryKey = 'id';
    public $timestamps = false;

}
