<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionInspeccionDsh extends Mailable
{
    use Queueable, SerializesModels;

    public $datos;

    // Recibimos los datos de la inspección.
    public function __construct($datos)
    {
        $this->datos = $datos;
    }

    public function build()
    {
        return $this->subject('📅 Nueva Asignación: Inspección DSH (RTS)')
                    ->view('emails.dsh.asignacion');
    }
}