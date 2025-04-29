<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Municipio;

class Departamento extends Model
{
    use HasFactory;
    protected $table = "departamento"; 
    protected $primaryKey = 'DEPA_ID';
    public $incrementing = true;
    public $timestamps = false;
    
    public function GetMunicipios()
    {
        return $this->hasMany(Municipio::class, 'DEPA_ID');
    }
    
}
