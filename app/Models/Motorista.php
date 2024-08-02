<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorista extends Model
{
    use HasFactory;
    protected $table = 't_matpel_motorista';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
