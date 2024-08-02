<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentosVarios extends Model
{
    use HasFactory;
    protected $table = 'documentos_varios';
    protected $primaryKey = 'DOCVAR_ID';
    public $timestamps = false;
}
