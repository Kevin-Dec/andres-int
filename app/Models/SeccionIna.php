<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeccionIna extends Model{
    use HasFactory;
    protected $table = 'tabla_seccion_ina';
    protected $primaryKey = 'ID_SECCION';
    public $timestamps = false;
}
