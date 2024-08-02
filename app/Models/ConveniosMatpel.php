<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConveniosMatpel extends Model
{
    use HasFactory;
    protected $table = 'convenios_matpel';
    protected $primaryKey = 'ID_CONVENIO';
    public $timestamps = false;
}
