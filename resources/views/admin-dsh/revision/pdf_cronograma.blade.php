<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cronograma {{ $prog->anio }} - {{ $prog->ptar->codigo_dsh }}</title>
    <style>
        /* CONFIGURACIÓN DE PÁGINA */
        @page { margin: 110px 40px 80px 40px; }
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 10px; color: #333; line-height: 1.3; }

        /* MARCA DE AGUA */
        .watermark {
            position: fixed; top: 50%; left: 50%; width: 100%; text-align: center;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px; font-weight: bold; color: rgba(0,0,0,0.08);
            z-index: -1000; text-transform: uppercase; white-space: nowrap;
        }
        .watermark.observado { color: rgba(255, 0, 0, 0.08); font-size: 55px; }
        .watermark.aprobado { color: rgba(40, 167, 69, 0.08); } 
        
        /* ENCABEZADO Y PIE FIJOS */
        header { position: fixed; top: -90px; left: 0px; right: 0px; height: 90px; border-bottom: 2px solid #002F6C; }
        footer { position: fixed; bottom: -60px; left: 0px; right: 0px; height: 40px; text-align: center; font-size: 8px; color: #777; border-top: 1px solid #ddd; padding-top: 5px; }

        /* ESTILOS GENERALES */
        h1 { font-size: 14px; font-weight: bold; text-transform: uppercase; margin: 0; color: #002F6C; }
        h2 { font-size: 11px; font-weight: bold; margin-top: 20px; margin-bottom: 8px; background-color: #002F6C; color: white; padding: 5px 10px; border-radius: 2px; text-transform: uppercase; }
        
        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-grid td { vertical-align: top; padding: 5px; }
        .box-title { font-weight: bold; font-size: 9px; color: #002F6C; text-transform: uppercase; border-bottom: 1px solid #ccc; margin-bottom: 4px; display: block; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 9px; page-break-inside: auto; }
        .data-table th { background-color: #f0f0f0; color: #333; padding: 6px; border: 1px solid #ccc; text-align: center; font-weight: bold; text-transform: uppercase; }
        .data-table td { border: 1px solid #ccc; padding: 6px; vertical-align: top; }
        
        .text-center { text-align: center; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; color: white; display: inline-block; }
        .bg-ord { background-color: #28a745; }
        .bg-esp { background-color: #ffc107; color: #333; }
        
        .param-group { margin-bottom: 6px; border-bottom: 1px dotted #eee; padding-bottom: 4px; }
        .param-group:last-child { border-bottom: none; }
        .group-label { font-weight: bold; font-size: 8px; text-transform: uppercase; display: block; margin-bottom: 2px; }
        .label-basic { color: #0056b3; }
        .label-sector { color: #d35400; }
        .param-list { color: #444; font-size: 8.5px; }

        .legal-text { font-size: 9px; text-align: justify; margin-bottom: 30px; color: #444; line-height: 1.4; border: 1px solid #eee; padding: 10px; background-color: #fcfcfc; }
        .signatures { margin-top: 20px; width: 100%; page-break-inside: avoid; }
        .sig-box { width: 45%; float: left; text-align: center; }
        .sig-line { border-top: 1px solid #333; margin: 0 10% 5px 10%; }
        
        .page-number:before { content: counter(page); }
    </style>
</head>
<body>

    @php
        $estado = $prog->estado; 
        $marcaTexto = '';
        $marcaClase = '';

        switch($estado) {
            case 'BORRADOR': $marcaTexto = 'BORRADOR - SIN VALIDEZ'; break;
            case 'OBSERVADO': $marcaTexto = 'DOCUMENTO OBSERVADO'; $marcaClase = 'observado'; break;
            case 'ENVIADO': $marcaTexto = 'EN PROCESO DE REVISIÓN'; break;
            case 'APROBADO': $marcaTexto = 'APROBADO - OFICIAL'; $marcaClase = 'aprobado'; break;
        }
        $tieneTitular = !empty($prog->ptar->titular);
    @endphp

    @if(!empty($marcaTexto))
        <div class="watermark {{ $marcaClase }}">{{ $marcaTexto }}</div>
    @endif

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

    <footer>
        Base Legal: Reglamento Técnico Salvadoreño RTS 13.05.01:24 | Ley de Procedimientos Administrativos (LPA).<br>
        Sistema de Evaluación Ambiental (SEA) - Pág. <span class="page-number"></span>
    </footer>

    <!-- I. IDENTIFICACIÓN -->
    <h2>I. IDENTIFICACIÓN Y UBICACIÓN</h2>
    <table class="info-grid">
        <tr>
            <td width="50%" style="border-right: 1px solid #ddd;">
                <span class="box-title">DATOS DE LA INSTALACIÓN (PTAR)</span>
                <strong>Nombre:</strong> {{ $prog->ptar->nombre_ptar }}<br>
                <strong>Tipo:</strong> 
                @if(($prog->ptar->id_tipo_ptar ?? 1) == 1)
                    <span class="badge bg-ord">ORDINARIA</span>
                @else
                    <span class="badge bg-esp">ESPECIAL</span>
                @endif
                <br><br>
                <span class="box-title">UBICACIÓN</span>
                @php
                    // Adaptación al modelo interno
                    $distrito = $prog->ptar->distritoRel ?? $prog->ptar->distrito;
                    $muni     = $distrito ? $distrito->municipio : null;
                    $depto    = $muni ? $muni->departamento : null;
                @endphp
                <table style="width: 100%; font-size: 9px;">
                    <tr><td width="30%"><strong>Depto:</strong></td><td>{{ $depto->DEPA_NOMBRE ?? '---' }}</td></tr>
                    <tr><td><strong>Muni:</strong></td><td>{{ $muni->MUNI_NOMBRE ?? '---' }}</td></tr>
                    <tr><td><strong>Dist:</strong></td><td>{{ $distrito->DIST_NOMBRE ?? '---' }}</td></tr>
                    <tr><td><strong>Dir:</strong></td><td>{{ $prog->ptar->direccion_fisica ?? '---' }}</td></tr>
                </table>
            </td>
            <td width="50%">
                <span class="box-title">RESPONSABILIDAD LEGAL</span>
                @if($tieneTitular)
                    <strong>Razón Social:</strong> {{ $prog->ptar->titular->TITU_NOMBRE }}<br>
                    <strong>NIT/DUI:</strong> {{ $prog->ptar->titular->TITU_NIT ?? '---' }}<br>
                @else
                    <div style="color:red;">SIN TITULAR VINCULADO</div>
                @endif
                <br>
                <span class="box-title">RESPONSABILIDAD TÉCNICA</span>
                @if($prog->ptar->gestor)
                    <strong>Nombre:</strong> {{ $prog->ptar->gestor->TITU_NOMBRE }}<br>
                    <strong>NIT/DUI:</strong> {{ $prog->ptar->gestor->TITU_NIT ?? '---' }}
                @else
                    <em>Autogestión por Titular</em>
                @endif
            </td>
        </tr>
    </table>

    <!-- II. PERFIL OPERATIVO -->
    <h2>II. PERFIL OPERATIVO Y FRECUENCIA</h2>
    <table class="data-table">
        <thead>
            <tr><th>Parámetro</th><th>Valor Declarado</th><th>Frecuencia RTS</th><th>Cantidad Mínima</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Caudal Operativo</strong></td>
                <td class="text-center">{{ number_format($prog->caudal_operativo, 2) }} m³/día</td>
                <td class="text-center">{{ $freqAgua['txt'] }}</td>
                <td class="text-center">{{ $freqAgua['num'] }} campañas/año</td>
            </tr>
            <tr>
                <td><strong>Producción Lodos</strong></td>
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
        <strong>Sectores Productivos:</strong> 
        @if(isset($sectoresNombres) && count($sectoresNombres) > 0)
            {{ implode(', ', $sectoresNombres->toArray()) }}.
        @else
            <em>Solo parámetros básicos.</em>
        @endif
    </div>

    <!-- III. CRONOGRAMA -->
    <h2>III. CRONOGRAMA DE EJECUCIÓN</h2>
    
    <h3 style="font-size: 10px; margin-bottom: 5px; color: #0056b3; border-bottom: 1px solid #ccc;">A. AGUAS RESIDUALES Y MEDIO RECEPTOR</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="12%">Fecha</th>
                <th width="18%">Punto</th>
                <th width="10%">Tipo</th>
                <th width="15%">Laboratorio</th>
                <th width="45%">Parámetros</th>
            </tr>
        </thead>
        <tbody>
            @php
                $eventosAgua = $prog->eventos->filter(fn($e) => in_array($e->punto->matriz->codigo, ['AGUA', 'RECEPTOR']))->sortBy('fecha_hora_programada');
            @endphp
            @forelse($eventosAgua as $ev)
                <tr>
                    <td class="text-center">
                        <strong>{{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }}</strong><br>
                        {{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('h:i A') }}
                    </td>
                    <td>{{ $ev->punto->nombre }}</td>
                    <td class="text-center">{{ $ev->tipo_muestra }}</td>
                    <td>{{ $ev->otro_laboratorio ?? $ev->laboratorio->nombre }}</td>
                    <td>
                        @php
                            $detalles = $ev->detalles;
                            $grupos = [];
                            foreach($detalles as $d) {
                                if($d->parametro->tipo == 'ESPECIFICO' && isset($mapaParamSector[$d->id_parametro])) {
                                    $grupos[$mapaParamSector[$d->id_parametro]][] = $d->parametro->nombre;
                                } else {
                                    $grupos['BÁSICOS / COMUNES'][] = $d->parametro->nombre;
                                }
                            }
                        @endphp
                        @foreach($grupos as $titulo => $lista)
                            <div class="param-group">
                                <span class="group-label {{ $titulo == 'BÁSICOS / COMUNES' ? 'label-basic' : 'label-sector' }}">{{ $titulo }}:</span>
                                <span class="param-list">{{ implode(', ', $lista) }}</span>
                            </div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Sin programación registrada.</td></tr>
            @endforelse
        </tbody>
    </table>

    @php
        $eventosLodo = $prog->eventos->filter(fn($e) => $e->punto->matriz->codigo == 'LODO')->sortBy('fecha_hora_programada');
    @endphp

    @if($eventosLodo->count() > 0)
        <h3 style="font-size: 10px; margin-bottom: 5px; color: #c0392b; border-bottom: 1px solid #ccc;">B. LODOS RESIDUALES</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="12%">Fecha</th>
                    <th width="18%">Punto</th>
                    <th width="10%">Método</th>
                    <th width="15%">Laboratorio</th>
                    <th width="45%">Análisis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eventosLodo as $ev)
                    <tr>
                        <td class="text-center">{{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }}</td>
                        <td>{{ $ev->punto->nombre }}</td>
                        <td class="text-center">{{ $ev->tipo_muestra }}</td>
                        <td>{{ $ev->otro_laboratorio ?? $ev->laboratorio->nombre }}</td>
                        <td><span class="param-list">{{ $ev->detalles->map(fn($d) => $d->parametro->nombre)->implode(', ') }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- IV. JUSTIFICACIONES (SECCIÓN CRÍTICA AGREGADA) -->
    <h2>IV. JUSTIFICACIONES TÉCNICAS Y NOTAS</h2>
    
    @php
        // Obtener Inconsistencias (Consulta Directa para Sistema Interno)
        $inconsistencias = \Illuminate\Support\Facades\DB::table('dsh_programacion_inconsistencias')
            ->where('id_programacion', $prog->id_programacion)
            ->get();

        $hayInconsistencias = $inconsistencias->count() > 0;
        
        $hayNotasEventos = false;
        foreach($prog->eventos as $ev) { if(!empty($ev->justificacion)) $hayNotasEventos = true; }
    @endphp

    @if($hayInconsistencias || $hayNotasEventos)
        <table class="data-table">
            <thead>
                <tr><th width="30%">Incumplimiento / Referencia</th><th width="70%">Justificación Técnica Declarada</th></tr>
            </thead>
            <tbody>
                {{-- A. Inconsistencias Normativas --}}
                @foreach($inconsistencias as $inc)
                    <tr>
                        <td style="background-color: #fff5f5; color: #c0392b;">
                            <strong>Incumplimiento Normativo:</strong><br>
                            {{ $inc->descripcion_error }}<br>
                            <span style="font-size: 8px;">Ref: {{ $inc->normativa_referencia }}</span>
                        </td>
                        <td style="font-style: italic;">
                            {{ $inc->justificacion_usuario }}
                        </td>
                    </tr>
                @endforeach

                {{-- B. Notas por Evento --}}
                @foreach($prog->eventos->sortBy('fecha_hora_programada') as $ev)
                    @if(!empty($ev->justificacion))
                        <tr>
                            <td>
                                <strong>Nota en Muestreo:</strong><br>
                                {{ \Carbon\Carbon::parse($ev->fecha_hora_programada)->format('d/m/Y') }} - {{ $ev->punto->nombre }}
                            </td>
                            <td>{{ $ev->justificacion }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @else
        <div style="border: 1px solid #ccc; padding: 10px; text-align: center; color: #555; font-style: italic; margin-bottom: 20px;">
            No se registraron justificaciones ni observaciones técnicas adicionales. Programación Conforme.
        </div>
    @endif

    <!-- V. DECLARACIÓN -->
    <div class="signatures">
        <div class="legal-text">
            <strong>DECLARACIÓN TÉCNICA DE BUENA FE:</strong><br>
            La presente Programación Anual se presenta bajo el <strong>Principio de Buena Fe</strong> (Art. 3, numeral 9) y el <strong>Principio de Verdad Material</strong> (Art. 3, numeral 8) establecidos en la <strong>Ley de Procedimientos Administrativos (LPA)</strong>. 
            El Titular y el Responsable Técnico manifiestan que la información aquí consignada es fidedigna y refleja la planificación operativa real del sistema de tratamiento, comprometiéndose a ejecutar los muestreos y análisis conforme a las frecuencias y parámetros establecidos en el <strong>Reglamento Técnico Salvadoreño RTS 13.05.01:24</strong> (Acuerdo N° 130), asumiendo las responsabilidades administrativas y legales derivadas de su incumplimiento o falsedad.
        </div>

        <!-- FIRMA ÚNICA CENTRALIZADA -->
    <div style="width: 100%; text-align: center; margin-top: 40px;">
        
        <!-- Línea de firma más ancha -->
        <div style="border-top: 1px solid #333; margin: 0 auto 10px auto; width: 60%;"></div>
        
        <!-- NOMBRE DEL RESPONSABLE (Gestor o Titular si autogestiona) -->
        <strong style="text-transform: uppercase; font-size: 11px;">
            @if($prog->ptar->gestor)
                {{ $prog->ptar->gestor->TITU_NOMBRE }}
            @elseif($tieneTitular)
                {{ $prog->ptar->titular->TITU_NOMBRE }}
            @else
                PENDIENTE DE ASIGNACIÓN
            @endif
        </strong>
        <br>
        
        <!-- NUEVO TÍTULO DEL CARGO -->
        <span style="font-weight: bold; font-size: 10px;">ENCARGADO DE GESTIÓN PTAR</span>
        <br>
        
        <!-- NOMBRE DE LA PLANTA (Debajo del cargo) -->
        <span style="font-size: 9px; color: #555; display: block; margin-top: 2px;">
            {{ $prog->ptar->nombre_ptar }}
        </span>

        <!-- DUI/NIT del Firmante -->
        <span style="font-size: 8px; color: #777;">
            @if($prog->ptar->gestor)
                DUI/NIT: {{ $prog->ptar->gestor->TITU_NIT }}
            @elseif($tieneTitular)
                DUI/NIT: {{ $prog->ptar->titular->TITU_NIT }}
            @endif
        </span>

    </div>
    
    <div style="clear: both;"></div>
    </div>

</body>
</html>