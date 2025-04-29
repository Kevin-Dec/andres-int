<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaPia extends Model{
    use HasFactory;
    protected $table = 'tabla_categoria_pia';
    protected $primaryKey = 'ID_PIA';
    public $timestamps = false;
}
