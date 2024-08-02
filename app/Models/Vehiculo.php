<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;
    protected $table = 't_matpel_vehiculo';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
