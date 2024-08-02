<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocMatpel extends Model
{
    use HasFactory;
    protected $table = 'tipodoc_matpel';
    protected $primaryKey = 'ID_TIPODOC';
    public $timestamps = false;
}
