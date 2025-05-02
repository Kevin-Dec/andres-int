<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TablaAnalisis extends Model
{
    use HasFactory;
    protected $table = "tabla_analisis";
    protected $primaryKey = 'TABA_ID';
    public $timestamps = false;
    protected $fillable = ['LAYER_TYPE', 'ID', 'QUESTION_TEXT', 'ANSWER', 'LAYER_NAME', 'DIST_VAL',
                        'DIST_UNITS', 'ATT_FIELD', 'PHYSICAL_TYPE', 'MXD_LAYER_NAME', 'UNIQUE_ID', 'ID_TMP'];
}
