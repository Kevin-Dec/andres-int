<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteMatpel extends Model
{
    use HasFactory;
    protected $table = 'tramite_matpel';
    protected $primaryKey = 'ID_TRAMITE';
    public $timestamps = false;
}
