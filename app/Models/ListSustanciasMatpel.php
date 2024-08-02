<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListSustanciasMatpel extends Model
{
    use HasFactory;
    protected $table = 'list_sustancias_matpel';
    protected $primaryKey = 'ID_SUSTANCIA';
    public $timestamps = false;
}
