<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sustancia extends Model
{
    use HasFactory;
    protected $table = 't_matpel_csustancias';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
