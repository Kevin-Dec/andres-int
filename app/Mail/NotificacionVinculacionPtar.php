<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionVinculacionPtar extends Mailable
{
    use Queueable, SerializesModels;

    public $datos;

    /**
     * @param array $datos [ptar, titular, accion, mensaje]
     */
    public function __construct($datos)
    {
        $this->datos = $datos;
    }

    public function build()
    {
        $esAprobado = $this->datos['accion'] === 'APROBADO';
        $ptarNombre = $this->datos['ptar'];
        
        $asunto = $esAprobado 
            ? "✅ Acceso Aprobado: Gestión PTAR $ptarNombre"
            : "⛔ Solicitud Rechazada: Gestión PTAR $ptarNombre";

        return $this->subject($asunto)
                    ->view('emails.dsh.vinculacion');
    }
}