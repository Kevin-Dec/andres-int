<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoMatpel extends Model
{
    use HasFactory;
    protected $table = 'tipo_matpel';
    protected $primaryKey = 'ID_MATPEL';
    public $timestamps = false;
}
