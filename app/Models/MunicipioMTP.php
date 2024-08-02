<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MunicipioMTP extends Model
{
    use HasFactory;
    protected $table = 'municipio_mtp';
    protected $primaryKey = 'MUNI_ID';
    public $timestamps = false;
}
