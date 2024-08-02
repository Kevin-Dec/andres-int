<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificacionEmail extends Model
{
    use HasFactory;
    protected $table = 'NOTIFICACION_EMAIL';
    protected $primaryKey = 'ID_NOTIFICACION_MAIL';
    public $timestamps = false;
    protected $fillable = ['DESTINATARIO', 'ASUNTO', 'CUERPO_CORREO', 'FECHA_INSERT', 'ID_USUARIO_DESTINO'];
}
