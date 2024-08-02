<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inicio extends Model
{
    use HasFactory;
    protected $table = 'proyecto';
    protected $primaryKey = 'PROY_ID';
    protected $guarded = [];

    public function estado_general(){
        return $this->hasOne(Estado_General::class, 'ESTG_ID', 'TITU_ID');
    }
}