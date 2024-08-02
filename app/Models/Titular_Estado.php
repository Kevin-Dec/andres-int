<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titular_Estado extends Model
{
    use HasFactory;
    protected $table = 'titular_estado';
    protected $primaryKey = 'TITE_ID';
    protected $guarded = [];
    public $timestamps = false;
}
