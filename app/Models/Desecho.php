<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Desecho extends Model
{
    use HasFactory;
    protected $table = 't_matpel_desechos';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
