<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursoGoogle extends Model
{
    use HasFactory;
    protected $table = 'RECURSOS_GOOGLE';
    protected $primaryKey = 'ID_RECURSO';
    public $timestamps = false;
}
