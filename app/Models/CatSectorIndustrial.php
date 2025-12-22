<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatSectorIndustrial extends Model
{
    use HasFactory;

    protected $table = 'cat_sectores_industriales';
    protected $primaryKey = 'id_sector';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    // Relación Muchos a Muchos con PTAR
    public function ptars()
    {
        return $this->belongsToMany(
            Ptar::class,
            'dsh_ptars_sectores', // Nombre de la tabla pivote en tu SQL
            'id_sector',
            'id_ptar'
        );
    }
    
    // Relación con Reglas Sectoriales (Opcional, pero útil a futuro)
    // public function reglas() {
    //    return $this->hasMany(CatReglaSectorial::class, 'id_sector');
    // }
}