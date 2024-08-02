<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recursos extends Model
{
    use HasFactory;
    protected $table = 'recursos';
    protected $primaryKey = 'RECU_ID';
    protected $guarded = [];

    public function modulos(){
        return $this->hasOne(Modulos::class, 'MODU_ID','MODU_ID');
    }
}
