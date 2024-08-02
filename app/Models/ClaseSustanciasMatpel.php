<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaseSustanciasMatpel extends Model
{
    use HasFactory;
    protected $table = 'clase_sustancias_matpel';
    protected $primaryKey = 'ID_CLASE';
    public $timestamps = false;
}
