<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatDestinoEfluente extends Model
{
    use HasFactory;

    protected $table = 'cat_destinos_efluente';
    protected $primaryKey = 'id_destino';
    public $timestamps = false;

    protected $fillable = [
        'codigo', // Ej: RECEPTOR, ALCANTARILLADO
        'nombre',
        'descripcion'
    ];
}