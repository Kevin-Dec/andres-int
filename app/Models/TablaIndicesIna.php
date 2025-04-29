<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TablaIndicesIna extends Model
{
    use HasFactory;
    protected $table = 'tabla_indices_ina';
    protected $primaryKey = 'ID_INDICE';
    public $timestamps = false;
}
