<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfirmaDocumento extends Model
{
    use HasFactory;
    protected $table = 'confirma_documento';
    protected $primaryKey = 'COND_ID';
    public $timestamps = false; 
}
