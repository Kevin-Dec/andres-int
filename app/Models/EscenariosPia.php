<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EscenariosPia extends Model{
    use HasFactory;
    protected $table = 'tabla_escenarios_pia';
    protected $primaryKey = 'ID_ESCENARIO';
    public $timestamps = false;
}
