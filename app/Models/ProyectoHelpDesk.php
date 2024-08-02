<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoHelpDesk extends Model
{
    use HasFactory;
    protected $table = 'proyecto_help_desk';
    protected $primaryKey = 'PRHD_ID';
    //public $timestamps = false;
}
