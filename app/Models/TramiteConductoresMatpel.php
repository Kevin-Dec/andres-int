<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteConductoresMatpel extends Model
{
    use HasFactory;
    protected $table = 'tramite_conductores_matpel';
    protected $primaryKey = 'ID_CONDUCTORES';
    public $timestamps = false;
}
