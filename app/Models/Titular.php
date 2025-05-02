<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Titular  extends Authenticatable
{
    use HasFactory;
    protected $table = "titular"; 
    protected $primaryKey = 'TITU_ID';
    public $incrementing = true;
    public $timestamps = false;
   
}