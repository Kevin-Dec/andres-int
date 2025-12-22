<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MunicipioMTP extends Model
{
    use HasFactory;
    
    protected $table = 'municipio_mtp';
    protected $primaryKey = 'MUNI_ID';
    public $timestamps = false;

    // Relación: Un Municipio (Nuevo) pertenece a un Departamento
    public function departamento()
    {
        // Apuntamos al modelo 'Departamento' (Singular)
        return $this->belongsTo(\App\Models\Departamento::class, 'DEPA_ID', 'DEPA_ID');
    }
}
