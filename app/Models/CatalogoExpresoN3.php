<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogoExpresoN3 extends Model{
    use HasFactory;
    protected $table = 'catalogo_expreso_n3';
    protected $primaryKey = 'ID_CATALOGO_EXPRESO_N3';
    public $timestamps = false;
}
