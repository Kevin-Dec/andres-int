<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteMaterialesMatpel extends Model
{
    use HasFactory;
    protected $table = 'tramite_materiales_matpel';
    protected $primaryKey = 'ID_MATERIAL';
    public $timestamps = false;
}
