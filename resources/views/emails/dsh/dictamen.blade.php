<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .header { background-color: #0054a6; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        
        /* Cajas de estado dinámicas */
        .info-box { padding: 15px; border-left: 5px solid; margin: 20px 0; background-color: #f9f9f9; }
        .box-aprobado { border-color: #2fb344; } /* Verde */
        .box-observado { border-color: #f7a600; } /* Naranja */

        .label { font-weight: bold; font-size: 0.9em; text-transform: uppercase; color: #666; }
        .value { font-size: 1.1em; font-weight: bold; }
        .footer { background-color: #eee; padding: 10px; text-align: center; font-size: 12px; color: #777; }
        
        .btn { display: inline-block; padding: 10px 20px; color: white; text-decoration: none; border-radius: 3px; margin-top: 10px; }
        .btn-blue { background-color: #0054a6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Ministerio de Medio Ambiente</h2>
            <h3>Sistema de Evaluación Ambiental (SEA)</h3>
        </div>
        
        <div class="content">
            <p>Estimado(a) Titular/Encargado gestión PTAR <strong>{{ $datos['titular'] }}</strong>,</p>
            
            <p>Se le notifica que su <strong>Programación Anual de Muestreos {{ $datos['anio'] }}</strong> ha sido gestionada con el siguiente resultado:</p>

            {{-- CAJA DE INFORMACIÓN --}}
            <div class="info-box {{ $datos['estado'] == 'APROBADO' ? 'box-aprobado' : 'box-observado' }}">
                <p><span class="label">Planta (PTAR):</span><br> {{ $datos['ptar'] }}</p>
                <p><span class="label">Código DSH:</span><br> {{ $datos['codigo'] }}</p>
                <p><span class="label">Estado del Trámite:</span><br> 
                    <strong style="color: {{ $datos['estado'] == 'APROBADO' ? '#2fb344' : '#d63939' }}">
                        {{ $datos['estado'] }}
                    </strong>
                </p>
            </div>

            <p><strong>📋 Dictamen Técnico / Observaciones:</strong></p>
            <div style="background-color: #fff; border: 1px solid #eee; padding: 15px; border-radius: 4px;">
                {{-- Imprimimos el texto guardado en la BD respetando saltos de línea --}}
                {!! nl2br(e($datos['observaciones'])) !!}
            </div>

            @if($datos['estado'] === 'OBSERVADO')
                <p style="color: #d63939; font-size: 0.9em;">
                    ⚠️ <strong>Acción Requerida:</strong> Por favor ingrese al sistema, subsane las observaciones indicadas y envíe nuevamente la programación para su revisión.
                </p>
            @else
                <p style="color: #2fb344; font-size: 0.9em;">
                    ✅ <strong>Proceso Completado:</strong> Su Cronograma Oficial ha sido generado. Puede descargarlo ingresando al sistema.
                </p>
            @endif

            <center>
                <a href="https://sea.ambiente.gob.sv" class="btn btn-blue">Ir al Sistema SEA</a>
            </center>
        </div>

        <div class="footer">
            Dirección General de Seguridad Hídrica - Notificación Automática<br>
            No responda a este correo.
        </div>
    </div>
</body>
</html>