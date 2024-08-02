<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudio extends Model
{
    use HasFactory;
    protected $table = "estudio";
    protected $primaryKey = 'ESTU_ID';
    public $incrementing = true;
    public $timestamps = false;
}
