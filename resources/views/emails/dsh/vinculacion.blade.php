<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background-color: #0054a6; padding: 25px; text-align: center; color: white; }
        .content { padding: 30px; color: #333; line-height: 1.6; }
        .btn { display: inline-block; padding: 12px 25px; background-color: #0054a6; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; }
        .alert-box { padding: 15px; border-radius: 4px; margin: 20px 0; border-left: 5px solid; }
        .approved { background-color: #e6fffa; border-color: #38b2ac; color: #234e52; }
        .rejected { background-color: #fff5f5; border-color: #fc8181; color: #742a2a; }
        .footer { background-color: #eee; padding: 15px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">Sistema de Evaluación Ambiental (SEA)</h2>
            <p style="margin:5px 0 0; opacity:0.9;">Gestión de Plantas de Tratamiento</p>
        </div>

        <div class="content">
            <p>Estimado(a) <strong>{{ $datos['titular'] }}</strong>,</p>

            <p>Su solicitud para gestionar la planta de tratamiento <strong>{{ $datos['ptar'] }}</strong> ha sido procesada.</p>

            {{-- CAJA DE ESTADO --}}
            @if($datos['accion'] === 'APROBADO')
                <div class="alert-box approved">
                    <h3 style="margin-top:0;">✅ Solicitud Aprobada</h3>
                    <p style="margin-bottom:0;">Ya tiene acceso habilitado para registrar la programación de muestreos y gestionar esta instalación en el sistema.</p>
                </div>
            @else
                <div class="alert-box rejected">
                    <h3 style="margin-top:0;">⛔ Solicitud Rechazada</h3>
                    <p style="margin-bottom:0;">La vinculación ha sido denegada por el administrador.</p>
                </div>
            @endif

            {{-- MENSAJE DEL TÉCNICO --}}
            <p><strong>📝 Mensaje del Revisor / Observaciones:</strong></p>
            <div style="background-color:#fafafa; border:1px solid #ddd; padding:15px; border-radius:5px; font-style:italic;">
                "{{ $datos['mensaje'] }}"
            </div>

            <div style="text-align: center;">
                <a href="https://sea.ambiente.gob.sv" class="btn">Ingresar al Sistema</a>
            </div>
        </div>

        <div class="footer">
            Dirección General de Seguridad Hídrica<br>
            Este es un mensaje automático, por favor no responda.
        </div>
    </div>
</body>
</html>