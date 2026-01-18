<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CatTipoReuso extends Model {
    protected $table = 'cat_tipos_reuso';
    protected $primaryKey = 'id_tipo_reuso';
    public $timestamps = false;
}