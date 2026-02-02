<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionDictamenDsh extends Mailable
{
    use Queueable, SerializesModels;

    public $datos;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($datos)
    {
        $this->datos = $datos;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Determinamos el asunto según si fue aprobado u observado
        $estado = $this->datos['estado'] ?? 'NOTIFICACIÓN';
        $codigo = $this->datos['codigo'] ?? 'S/C';
        
        $asunto = ($estado === 'APROBADO') 
            ? "✅ APROBADO: Programación de Muestreos $codigo"
            : "⚠️ OBSERVADO: Programación de Muestreos $codigo";

        // Retornamos la vista del correo
        return $this->subject($asunto)
                    ->view('emails.dsh.dictamen');
    }
}