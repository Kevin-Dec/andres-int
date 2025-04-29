<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivisionIna extends Model{
    use HasFactory;
    protected $table = 'tabla_division_ina';
    protected $primaryKey = 'ID_DIVISION';
    public $timestamps = false;
}