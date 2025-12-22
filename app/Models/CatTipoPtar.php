<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatTipoPtar extends Model
{
    use HasFactory;

    protected $table = 'cat_tipos_ptar';
    protected $primaryKey = 'id_tipo_ptar';
    public $timestamps = false; // No hay created_at/updated_at en el SQL

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo' // tinyint(1)
    ];

    protected $casts = [
        'activo' => 'boolean', // Para manejarlo como true/false en Laravel
    ];

    // Relación: Un tipo de PTAR puede estar asignado a muchas PTARs
    public function ptars()
    {
        return $this->hasMany(Ptar::class, 'id_tipo_ptar', 'id_tipo_ptar');
    }
}