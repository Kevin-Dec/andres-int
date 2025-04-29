<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiaProyecto extends Model{
    use HasFactory;
    protected $table = 'pia_proyecto';
    protected $primaryKey = 'ID_PIA_PROYECTO';
    public $timestamps = false;
}
