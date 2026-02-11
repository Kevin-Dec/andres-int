<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TramiteFacturaMatpel extends Model
{
    use HasFactory;
    protected $table = 'tramite_factura_matpel';
    protected $primaryKey = 'ID_FACTURA';
    public $timestamps = false;
}
