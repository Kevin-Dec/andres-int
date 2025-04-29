<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InaProyecto extends Model{
    use HasFactory;
    protected $table = 'ina_proyecto';
    protected $primaryKey = 'ID_INA_PROYECTO';
    public $timestamps = false;

    protected $fillable = [
        'PROY_ID',
        'ID_INA',
        'VALOR',
        'INA_DIRECTO',
        'COMPLETADO',
        'ACTIVO'
    ];
}
