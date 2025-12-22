<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class CatMatrizAmbiental extends Model {
    protected $table = 'cat_matrices_ambientales'; protected $primaryKey = 'id_matriz'; public $timestamps = false;
    protected $fillable = ['nombre', 'codigo', 'id_unidad'];
}