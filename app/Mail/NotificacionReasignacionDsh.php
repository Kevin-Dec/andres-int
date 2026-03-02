<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionReasignacionDsh extends Mailable
{
    use Queueable, SerializesModels;

    public $datos;

    // Recibimos los datos de la reasignación
    public function __construct($datos)
    {
        $this->datos = $datos;
    }

    public function build()
    {
        return $this->subject('🔄 Reasignación de Expediente DSH (PTAR)')
                    ->view('emails.dsh.reasignacion');
    }
}