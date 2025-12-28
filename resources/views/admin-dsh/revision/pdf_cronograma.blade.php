<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cronograma {{ $prog->anio }} - {{ $prog->ptar->codigo_dsh }}</title>
    <style>
        /* CONFIGURACIÓN DE PÁGINA */
        @page { margin: 110px 40px 80px 40px; }
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 10px; color: #333; line-height: 1.3; }

        /* MARCA DE AGUA (WATERMARK) */
        .watermark {
            position: fixed; top: 50%; left: 50%; width: 100%; text-align: center;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px; font-weight: bold; color: rgba(0,0,0,0.08);
            z-index: -1000; text-transform: uppercase; white-space: nowrap;
        }
        .watermark.observado { color: rgba(255, 0, 0, 0.08); font-size: 55px; }
        
        /* ENCABEZADO Y PIE FIJOS */
        header { position: fixed; top: -90px; left: 0px; right: 0px; height: 90px; border-bottom: 2px solid #002F6C; }
        footer { position: fixed; bottom: -60px; left: 0px; right: 0px; height: 40px; text-align: center; font-size: 8px; color: #777; border-top: 1px solid #ddd; padding-top: 5px; }

        /* TIPOGRAFÍA */
        h1 { font-size: 14px; font-weight: bold; text-transform: uppercase; margin: 0; color: #002F6C; }
        h2 { font-size: 11px; font-weight: bold; margin-top: 20px; margin-bottom: 8px; background-color: #002F6C; color: white; padding: 5px 10px; border-radius: 2px; text-transform: uppercase; }
        
        /* BLOQUES DE INFORMACIÓN */
        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-grid td { vertical-align: top; padding: 5px; }
        .box-title { font-weight: bold; font-size: 9px; color: #002F6C; text-transform: uppercase; border-bottom: 1px solid #ccc; margin-bottom: 4px; display: block; }
        
        /* ALERTA DE ERROR (TITULAR FALTANTE) */
        .alert-error {
            border: 1px dashed #c0392b; background-color: #fff5f5; color: #c0392b;
            padding: 8px; text-align: center; font-weight: bold; font-size: 10px; margin-top: 10px; text-transform: uppercase;
        }

        /* TABLAS DE DATOS */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9px; page-break-inside: auto; }
        .data-table th { background-color: #f0f0f0; color: #333; padding: 6px; border: 1px solid #ccc; text-align: center; font-weight: bold; text-transform: uppercase; }
        .data-table td { border: 1px solid #ccc; padding: 6px; vertical-align: top; }
        
        /* ESTILOS DE PARÁMETROS */
        .param-group { margin-bottom: 6px; border-bottom: 1px dotted #eee; padding-bottom: 4px; }
        .param-group:last-child { border-bottom: none; }
        .group-label { font-weight: bold; font-size: 8px; text-transform: uppercase; display: block; margin-bottom: 2px; }
        .label-basic { color: #0056b3; }
        .label-sector { color: #d35400; }
        .param-list { color: #444; font-size: 8.5px; }

        /* UTILIDADES */
        .text-center { text-align: center; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; color: white; display: inline-block; }
        .bg-ord { background-color: #28a745; }
        .bg-esp { background-color: #ffc107; color: #333; }
        .text-danger { color: #c0392b; font-weight: bold; }

        /* FIRMAS Y LEGAL */
        .legal-text { font-size: 9px; text-align: justify; margin-bottom: 30px; color: #444; line-height: 1.4; border: 1px solid #eee; padding: 10px; background-color: #fcfcfc; }
        .signatures { margin-top: 20px; width: 100%; page-break-inside: avoid; }
        .sig-box { width: 45%; float: left; text-align: center; }
        .sig-line { border-top: 1px solid #333; margin: 0 10% 5px 10%; }
        
        .page-number:before { content: counter(page); }
    </style>
</head>
<body>

    {{-- LÓGICA DE MARCA DE AGUA --}}
    @php
        $estado = $prog->estado; 
        $marcaTexto = '';
        $marcaClase = '';

        switch($estado) {
            case 'BORRADOR': $marcaTexto = 'BORRADOR - SIN VALIDEZ'; break;
            case 'OBSERVADO': $marcaTexto = 'DOCUMENTO OBSERVADO'; $marcaClase = 'observado'; break;
            case 'ENVIADO': $marcaTexto = 'EN PROCESO DE REVISIÓN'; break;
        }
        
        $tieneTitular = !empty($prog->ptar->titular);
    @endphp

    @if(!empty($marcaTexto))
        <div class="watermark {{ $marcaClase }}">{{ $marcaTexto }}</div>
    @endif

    <!-- ENCABEZADO -->
    <header>
        <table style="width: 100%; border-bottom: none;">
            <tr>
                <td width="70%" style="vertical-align: middle;">
                    <h1>Ministerio de Medio Ambiente y Recursos Naturales</h1>
                    <span style="font-size: 11px; color: #555;">Dirección General de Seguridad Hídrica</span><br>
                    <span style="font-size: 10px; font-weight: bold; color: #333;">PROGRAMACIÓN ANUAL DE MUESTREOS DE AGUAS RESIDUALES</span>
                </td>
                <td width="30%" style="text-align: right; vertical-align: middle;">
                    <div style="border: 1px solid #ccc; padding: 5px; border-radius: 4px; background: #f9f9f9;">
                        <strong>AÑO: {{ $prog->anio }}</strong><br>
                        <span style="font-size: 9px; color: #555;">Emisión: {{ date('d/m/Y H:i') }}</span><br>
                        <span style="font-size: 9px; font-weight: bold;">CÓDIGO: {{ $prog->ptar->codigo_dsh }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </header>

    <!-- PIE DE PÁGINA -->
    <footer>
        Base Legal: Reglamento Técnico Salvadoreño RTS 13.05.01:18 | Ley de Procedimientos Administrativos (LPA).<br>
        Sistema de Evaluación Ambiental (SEA) - Pág. <span class="page-number"></span>
    </footer>

    <!-- SECCIÓN I: IDENTIFICACIÓN Y UBICACIÓN -->
    <h2>I. IDENTIFICACIÓN Y UBICACIÓN</h2>
    <table class="info-grid">
        <tr>
            <!-- COLUMNA 1: PROYECTO -->
            <td width="50%" style="border-right: 1px solid #ddd;">
                <span class="box-title">DATOS DE LA INSTALACIÓN (PTAR)</span>
                <strong>Nombre:</strong> {{ $prog->ptar->nombre_ptar }}<br>
                <strong>Tipo:</strong> 
                @if($prog->ptar->id_tipo_ptar == 1)
                    <span class="badge bg-ord">ORDINARIA</span> (Doméstica)
                @else
                    <span class="badge bg-esp">ESPECIAL</span> (Industrial)
                @endif
                <br><br>
                
                <span class="box-title" style="margin-top: 5px;">UBICACIÓN GEOGRÁFICA</span>
                @php
                    $distritoObj = $prog->ptar->distrito; 
                    $muniObj     = $distritoObj ? $distritoObj->municipio : null; 
                    $deptoObj    = $muniObj ? $muniObj->departamento : null; 

                    $nombreDepto    = $deptoObj ? $deptoObj->DEPA_NOMBRE : '---';
                    $nombreMuni     = $muniObj ? $muniObj->MUNI_NOMBRE : '---';
                    $nombreDistrito = $distritoObj ? $distritoObj->DIST_NOMBRE : '---';
                    
                    $direccion = $prog->ptar->direccion_fisica ?? 'Sin dirección registrada';
                @endphp
                <table style="width: 100%; font-size: 9px;">
                    <tr><td width="30%"><strong>Departamento:</strong></td><td>{{ $nombreDepto }}</td></tr>
                    <tr><td><strong>Municipio:</strong></td><td>{{ $nombreMuni }}</td></tr>
                    <tr><td><strong>Distrito:</strong></td><td>{{ $nombreDistrito }}</td></tr>
                    <tr><td><strong>Dirección:</strong></td><td>{{ $direccion }}</td></tr>
                </table>
            </td>

            <!-- COLUMNA 2: RESPONSABLES -->
            <td width="50%">
                <span class="box-title">RESPONSABILIDAD LEGAL (TITULAR)</span>
                
                @if($tieneTitular)
                    <strong>Razón Social:</strong> {{ $prog->ptar->titular->TITU_NOMBRE }}<br>
                    <strong>DUI/NIT:</strong> {{ $prog->ptar->titular->TITU_NIT ?? '---' }}<br>
                @else
                    <div class="alert-error">
                        NO SE HA VINCULADO NINGÚN TITULAR A ESTA PLANTA
                    </div>
                @endif
                
                <br>
                
                <span class="box-title">RESPONSABILIDAD TÉCNICA (GESTOR)</span>
                @if($prog->ptar->gestor)
                    <strong>Nombre:</strong> {{ $prog->ptar->gestor->TITU_NOMBRE }}<br>
                    <strong>DUI/NIT:</strong> {{ $prog->ptar->gestor->TITU_NIT ?? '---' }}<br>
                    <strong>Calidad:</strong> {{ $prog->ptar->calidad_representante == 'RESPONSABLE_AMBIENTAL' ? 'Consultor / Técnico' : 'Representante Legal' }}
                @else
                    <em>Autogestión por el Titular.</em>
                @endif
            </td>
        </tr>
    </table>

    <!-- SECCIÓN II: PERFIL OPERATIVO -->
    <h2>II. PERFIL OPERATIVO Y FRECUENCIA</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Parámetro Operativo</th>
                <th>Valor Declarado</th>
                <th>Frecuencia Normativa (RTS)</th>
                <th>Cantidad Mínima</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Caudal Operativo (Q)</strong></td>
                <td class="text-center">{{ number_format($prog->caudal_operativo, 2) }} m³/día</td>
                <td class="text-center">{{ $freqAgua['txt'] }}</td>
                <td class="text-center">{{ $freqAgua['num'] }} campañas/año</td>
            </tr>
            <tr>
                <td><strong>Producción de Lodos</strong></td>
                <td class="text-center">{{ number_format($prog->produccion_lodos, 2) }} Ton/año</td>
                <td class="text-center">{{ $freqLodos['txt'] }}</td>
                <td class="text-center">{{ $freqLodos['num'] }} análisis/año</td>
            </tr>
            @if($freqReceptor['num'] > 0)
            <tr>
                <td><strong>Medio Receptor</strong></td>
                <td class="text-center">Aplica</td>
                <td class="text-center">{{ $freqReceptor['txt'] }}</td>
                <td class="text-center">{{ $freqReceptor['num'] }} campañas/año</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    <div style="font-size: 9px; margin-bottom: 10px;">
        <strong>Sectores Productivos Vinculados:</strong> 
        @if(isset($sectoresNombres) && count($sectoresNombres) > 0)
            {{ implode(', ', $sectoresNombres->toArray()) }}.
        @else
            <em>Ninguno (Solo parámetros básicos).</em>
        @endif
    </div>

    <!-- SECCIÓN III: CRONOGRAMA -->
    <h2>III. CRONOGRAMA DE EJECUCIÓN</h2>
    
    {{-- A. AGUAS RESIDUALES --}}
    <h3 style="font-size: 10px; margin-bottom: 5px; color: #0056b3; border-bottom: 1px solid #ccc;">A. AGUAS RESIDUALES Y MEDIO RECEPTOR</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">Fecha</th>
                <th width="15%">Punto</th>
                <th width="10%">Tipo</th>
                <th width="15%">Laboratorio</th>
                <th width="50%">Parámetros a Analizar</th>
            </tr>
        </thead>
        <tbody>
            @php
                $eventosAguaTotal = $prog->eventos->filter(function($e) {
                    return in_array($e->punto->matriz->codigo, ['AGUA', 'RECEPTOR']);
                })->sortBy('fecha_hora_programada');
            @endphp

            @forelse($eventosAguaTotal as $ev)
                <tr>
                    <td class="text-center">
                        <strong>{{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }}</strong><br>
                        {{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('h:i A') }}
                    </td>
                    <td>
                        {{ $ev->punto->nombre }}
                        @if($ev->punto->matriz->codigo == 'RECEPTOR') <br><span style="color:green; font-size:8px;">(Cuerpo Receptor)</span> @endif
                    </td>
                    <td class="text-center">
                        {{ $ev->tipo_muestra }}
                        @if($ev->tipo_muestra == 'SIMPLE' && $ev->punto->matriz->codigo == 'AGUA')
                            <br><span class="text-danger" style="font-size:7px;">(!) PUNTUAL</span>
                        @endif
                    </td>
                    <td>{{ $ev->otro_laboratorio ?? $ev->laboratorio->nombre }}</td>
                    <td>
                        @php
                            $detalles = $ev->detalles;
                            $grupos = [];
                            
                            foreach($detalles as $d) {
                                // --- CORRECCIÓN CRÍTICA DE SEGURIDAD ---
                                // Si el parámetro no existe (null), saltamos para evitar errores
                                if (!$d->parametro) continue; 
                                
                                if($d->parametro->tipo == 'ESPECIFICO' && isset($mapaParamSector[$d->id_parametro])) {
                                    $grupos[$mapaParamSector[$d->id_parametro]][] = $d->parametro->nombre;
                                } else {
                                    $grupos['BÁSICOS / COMUNES'][] = $d->parametro->nombre;
                                }
                            }
                        @endphp

                        @foreach($grupos as $titulo => $lista)
                            <div class="param-group">
                                <span class="group-label {{ $titulo == 'BÁSICOS / COMUNES' ? 'label-basic' : 'label-sector' }}">
                                    {{ $titulo }}:
                                </span>
                                <span class="param-list">{{ implode(', ', $lista) }}</span>
                            </div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No hay muestreos programados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- B. LODOS --}}
    @php
        $eventosLodo = $prog->eventos->filter(fn($e) => $e->punto->matriz->codigo == 'LODO')->sortBy('fecha_hora_programada');
    @endphp

    @if($eventosLodo->count() > 0)
        <h3 style="font-size: 10px; margin-bottom: 5px; color: #c0392b; border-bottom: 1px solid #ccc;">B. LODOS RESIDUALES</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="10%">Fecha</th>
                    <th width="15%">Punto</th>
                    <th width="10%">Método</th>
                    <th width="15%">Laboratorio</th>
                    <th width="50%">Análisis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eventosLodo as $ev)
                    <tr>
                        <td class="text-center">{{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }}</td>
                        <td>{{ $ev->punto->nombre }}</td>
                        <td class="text-center">
                            {{ $ev->tipo_muestra }}
                            @if($ev->tipo_muestra == 'CUARTEO') <br><span style="font-size:7px;">(Sólidos)</span> @endif
                            @if($ev->tipo_muestra == 'DIRECTO') <br><span style="font-size:7px;">(Líquidos)</span> @endif
                        </td>
                        <td>{{ $ev->otro_laboratorio ?? $ev->laboratorio->nombre }}</td>
                        <td>
                            <span class="param-list">
                                {{-- CORRECCIÓN DE SEGURIDAD: Verificar si parametro existe antes de leer nombre --}}
                                {{ $ev->detalles->map(fn($d) => $d->parametro ? $d->parametro->nombre : '')->filter()->implode(', ') }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- SECCIÓN IV: JUSTIFICACIONES Y NOTAS -->
    @if(!empty($prog->justificacion_usuario) || $prog->eventos->whereNotNull('justificacion')->count() > 0)
        <h2>IV. JUSTIFICACIONES TÉCNICAS Y NOTAS</h2>
        <table class="data-table">
            <thead>
                <tr><th width="20%">Referencia</th><th width="80%">Descripción / Justificación Declarada</th></tr>
            </thead>
            <tbody>
                @if(!empty($prog->justificacion_usuario))
                    <tr>
                        <td style="background-color: #fff3cd; font-weight: bold; text-align: center;">NOTA GENERAL</td>
                        <td style="font-style: italic; color: #856404;">{{ $prog->justificacion_usuario }}</td>
                    </tr>
                @endif
                @foreach($prog->eventos->sortBy('fecha_hora_programada') as $ev)
                    @if(!empty($ev->justificacion))
                        <tr>
                            <td>
                                <strong>{{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }}</strong><br>
                                <span style="font-size: 8px;">{{ $ev->punto->nombre }}</span>
                            </td>
                            <td>{{ $ev->justificacion }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- SECCIÓN V: DECLARACIÓN -->
    <div class="signatures">
        <div class="legal-text">
            <strong>DECLARACIÓN TÉCNICA DE BUENA FE:</strong><br>
            La presente Programación Anual se presenta bajo el <strong>Principio de Buena Fe</strong> (Art. 3, LPA) y el <strong>Principio de Verdad Material</strong> (Art. 3, LPA). 
            El Titular y el Responsable Técnico declaran que la información aquí consignada es fidedigna y refleja la planificación operativa real del sistema, comprometiéndose a ejecutar los muestreos conforme al <strong>RTS 13.05.01:18</strong>.
        </div>

        <div class="sig-box">
            <div class="sig-line"></div>
            @if($tieneTitular)
                <strong>{{ $prog->ptar->titular->TITU_NOMBRE }}</strong><br>
                TITULAR / REPRESENTANTE<br>
                <span style="font-size: 8px;">DUI/NIT: {{ $prog->ptar->titular->TITU_NIT }}</span>
            @else
                <strong style="color: #c0392b;">PENDIENTE DE VINCULACIÓN</strong><br>TITULAR
            @endif
        </div>

        <div class="sig-box">
            <div class="sig-line"></div>
            <strong>
                @if($prog->ptar->gestor)
                    {{ $prog->ptar->gestor->TITU_NOMBRE }}
                @else
                    {{ $prog->ptar->titular->TITU_NOMBRE ?? 'PENDIENTE' }}
                @endif
            </strong><br>
            RESPONSABLE TÉCNICO / GESTOR<br>
            <span style="font-size: 8px;">
                @if($prog->ptar->gestor)
                    DUI/NIT: {{ $prog->ptar->gestor->TITU_NIT }}
                @else
                    (Autogestión)
                @endif
            </span>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>