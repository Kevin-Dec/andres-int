<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class CatUnidadMedida extends Model {
    protected $table = 'cat_unidades_medida'; protected $primaryKey = 'id_unidad'; public $timestamps = false;
    protected $fillable = ['simbolo', 'nombre', 'tipo'];
}