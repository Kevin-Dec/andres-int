<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsaCategoria extends Model{
    use HasFactory;
    protected $table = 'isa_categoria';
    protected $primaryKey = 'ID_ISA_CATEGORIA';
    public $timestamps = false;
}
