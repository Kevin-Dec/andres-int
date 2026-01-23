<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .header { background-color: #0054a6; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .info-box { background-color: #f9f9f9; padding: 15px; border-left: 4px solid #0054a6; margin: 20px 0; }
        .footer { background-color: #eee; padding: 10px; text-align: center; font-size: 12px; color: #777; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Ministerio de Medio Ambiente</h2>
            <h3>Dirección General de Seguridad Hídrica</h3>
        </div>
        <div class="content">
            <p>Estimado(a) <strong>{{ $datos['tecnico'] }}</strong>,</p>
            
            <p>Se le ha asignado una nueva actividad de <strong>Vigilancia y Verificación (RTS)</strong>.</p>

            <div class="info-box">
                <p><strong>📍 PTAR:</strong> {{ $datos['ptar'] }}</p>
                <p><strong>🏭 Código:</strong> {{ $datos['codigo'] }}</p>
                <p><strong>📅 Fecha:</strong> {{ $datos['fecha'] }}</p>
                <p><strong>⏰ Hora:</strong> 08:00 AM (Estimada)</p>
                <p><strong>🧪 Ejecutor:</strong> {{ $datos['laboratorio'] }}</p>
            </div>

            <p><strong>Actividades a Supervisar:</strong></p>
            <ul>
                {!! $datos['actividades'] !!}
            </ul>

            <p><em>Favor verificar el transporte y equipo necesario para el cumplimiento del Art. 9.1 del RTS.</em></p>
        </div>
        <div class="footer">
            Sistema de Evaluación Ambiental (SEA) - Notificación Automática
        </div>
    </div>
</body>
</html>