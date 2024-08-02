<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudFirmaGoogle extends Model {
    use HasFactory;
    protected $table = 'SOLICITUD_FIRMA_GOOGLE';
    protected $primaryKey = 'ID_SOLICITUD_FIRMA';
    public $timestamps = false;
}
