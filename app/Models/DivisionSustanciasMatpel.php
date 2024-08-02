<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivisionSustanciasMatpel extends Model
{
    use HasFactory;
    protected $table = 'division_sustancias_matpel';
    protected $primaryKey = 'ID_DIVISION';
    public $timestamps = false;
}
