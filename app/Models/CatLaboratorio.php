<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatLaboratorio extends Model
{
    use HasFactory;

    protected $table = 'cat_laboratorios';
    protected $primaryKey = 'id_laboratorio';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo_acreditacion',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // Relación inversa: Un laboratorio tiene muchos eventos asignados
    public function eventos()
    {
        return $this->hasMany(EventoMuestreo::class, 'id_laboratorio', 'id_laboratorio');
    }
}