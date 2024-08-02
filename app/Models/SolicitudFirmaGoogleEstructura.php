<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudFirmaGoogleEstructura extends Model {
    use HasFactory;
    protected $table = 'SOLICITUD_FIRMA_GOOGLE_ESTRUCTURAS';
    protected $primaryKey = 'ID_SOLICITUD_FIRMA_GOOGLE_ESTRUCTURA';
    public $timestamps = false;
}
