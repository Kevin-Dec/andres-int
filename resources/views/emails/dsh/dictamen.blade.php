<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .header { background-color: #0054a6; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        
        /* Cajas de estado */
        .info-box { padding: 15px; border-left: 5px solid; margin: 20px 0; background-color: #f9f9f9; }
        .box-aprobado { border-color: #2fb344; } 
        .box-observado { border-color: #f7a600; } 

        .label { font-weight: bold; font-size: 0.9em; text-transform: uppercase; color: #666; }
        .value { font-size: 1.1em; font-weight: bold; }
        .footer { background-color: #eee; padding: 10px; text-align: center; font-size: 12px; color: #777; }
        
        .btn { display: inline-block; padding: 10px 20px; color: white; text-decoration: none; border-radius: 3px; margin-top: 10px; }
        .btn-blue { background-color: #0054a6; }

        /* Estilo para la lista de documentos */
        .steps-box { background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .doc-list { padding-left: 0; margin: 10px 0; list-style-type: none; }
        .doc-list li { margin-bottom: 12px; font-size: 0.95em; color: #333; border-bottom: 1px solid #dcfce7; padding-bottom: 8px; }
        .doc-list li:last-child { border-bottom: none; }
        .doc-title { color: #15803d; font-weight: bold; display: block; margin-bottom: 2px; }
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
                {!! nl2br(e($datos['observaciones'])) !!}
            </div>

            {{-- LÓGICA DE MENSAJES SEGÚN ESTADO --}}
            @if($datos['estado'] === 'OBSERVADO')
                
                {{-- CASO: OBSERVADO --}}
                <p style="color: #d63939; font-size: 0.9em; margin-top: 20px;">
                    ⚠️ <strong>Acción Requerida:</strong> Por favor ingrese al sistema, subsane las observaciones indicadas y envíe nuevamente la programación para su revisión.
                </p>

            @else
                
                {{-- CASO: APROBADO (LISTA DE DOCUMENTOS ESPECÍFICOS) --}}
                <div class="steps-box">
                    <p style="color: #15803d; margin-top: 0; font-weight: bold; border-bottom: 2px solid #15803d; padding-bottom: 5px;">
                        ✅ ¡Programación Aprobada!
                    </p>
                    <p style="font-size: 0.9em; color: #333;">
                        Para finalizar la formalización, es obligatorio que ingrese al sistema y cargue los siguientes documentos:
                    </p>
                    <ul class="doc-list">
                        <li>
                            <span class="doc-title">1. Cronograma Firmado (CRONOGRAMA)</span>
                            Es el PDF generado por el sistema, el cual debe ser descargado, impreso y firmado por el titular, representante legal o encargado de gestión PTAR
                        </li>
                        <li>
                            <span class="doc-title">2. Carta Compromiso Laboratorio (CARTA_COMPROMISO)</span>
                            Documento emitido por el laboratorio seleccionado donde conste que aceptan realizar los muestreos en las fechas programadas.
                        </li>
                        <li>
                            <span class="doc-title">3. Otros Documentos Anexos (OTROS)</span>
                            Cualquier otra documentación que crea relevante para el proceso o justificación.
                        </li>
                    </ul>
                </div>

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