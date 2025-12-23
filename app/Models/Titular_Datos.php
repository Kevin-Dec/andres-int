<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titular_Datos extends Model
{
    use HasFactory;
    protected $table = 'titular_datos';
    protected $primaryKey = 'TITD_ID';
    protected $guarded = [];
    public $timestamps = false; // Agrega esto si la tabla no tiene updated_at

    // Relación con el tipo
    // Asumo que tu otro modelo se llama 'Tipo_Titular_Datos'
   public function tipo_titular_datos() 
{
    // Aquí se conecta con el modelo que acabas de enviar
    return $this->belongsTo(Tipo_Titular_Datos::class, 'TITDA_ID', 'TITDA_ID');
}
    // Accessor para usar $dato->nombre_completo en el PDF
    public function getNombreCompletoAttribute()
    {
        return trim($this->TITD_NOMBRE . ' ' . $this->TITD_APELLIDO);
    }
}