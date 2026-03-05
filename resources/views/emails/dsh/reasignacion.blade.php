<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .header { background-color: #0054a6; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .info-box { background-color: #f9f9f9; padding: 15px; border-left: 4px solid #f59f00; margin: 20px 0; }
        .footer { background-color: #eee; padding: 10px; text-align: center; font-size: 12px; color: #777; }
        .alert-text { color: #d63939; font-weight: bold; }
        
        /* Estilos del botón */
        .btn-container { text-align: center; margin: 30px 0 10px 0; }
        .btn-sea {
            background-color: #0054a6;
            color: #ffffff !important;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }
        .btn-sea:hover { background-color: #004080; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0; padding-bottom: 5px;">Ministerio de Medio Ambiente</h2>
            <h3 style="margin: 0; font-weight: normal;">Dirección General de Seguridad Hídrica</h3>
        </div>
        <div class="content">
            <p>Estimado(a) <strong>{{ $datos['tecnico'] }}</strong>,</p>
            
            <p>Se le informa que se le ha <strong style="color: #f59f00;">reasignado</strong> la revisión y gestión administrativa de la siguiente programación anual.</p>

            <div class="info-box">
                <p style="margin: 5px 0;"><strong>📍 PTAR:</strong> {{ $datos['ptar'] }}</p>
                <p style="margin: 5px 0;"><strong>🏭 Código:</strong> {{ $datos['codigo'] }}</p>
                <p style="margin: 5px 0;"><strong>📅 Año Programación:</strong> {{ $datos['anio'] }}</p>
            </div>

            <p><strong>Motivo de la reasignación:</strong></p>
            <p style="padding: 12px; background-color: #f1f5f9; border-radius: 4px; font-style: italic; border: 1px solid #e2e8f0; color: #475569;">
                "{{ $datos['motivo'] }}"
            </p>

            <p style="text-align: center; color: #555; margin-top: 25px;">
                <em>Favor ingresar al Sistema de Evaluación Ambiental (SEA) para continuar con el proceso correspondiente.</em>
            </p>

            <!-- BOTÓN AL SEA. -->
            <div class="btn-container">
                <a href="https://seadec.ambiente.gob.sv" target="_blank" class="btn-sea">
                    Ingresar al Sistema SEA
                </a>
            </div>

        </div>
        <div class="footer">
            Sistema de Evaluación Ambiental (SEA) - Notificación Automática<br>
            <span style="font-size: 10px; color: #999;">Por favor, no responda a este correo.</span>
        </div>
    </div>
</body>
</html>