<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PositivosNegativos extends Model {
    use HasFactory;
    protected $table = 'tabla_positivos_negativos';
    protected $primaryKey = 'ID_NEG_POS';
    public $timestamps = false;
}
