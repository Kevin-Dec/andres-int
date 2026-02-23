<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorización Ambiental N3</title>
    <style>
        /* Regla para que Google Docs asigne los márgenes correctos desde el inicio */
        @page {
            margin-top: 30pt;
            margin-bottom: 40pt;
            margin-left: 40pt;
            margin-right: 30pt;
        }
    </style>
</head>
<body style="font-family: 'Arial', sans-serif; font-size: 10pt; color: #000; line-height: 1.4;">

    @php
        /* ========================================================================= 
           LÓGICA DE ANCHOS DINÁMICOS (PDF vs GOOGLE DOCS)
           ========================================================================= */
        $isGoogle = isset($esGoogleDoc) && $esGoogleDoc;
        
        // 110% compensa los márgenes automáticos de Google Docs
        $w110 = $isGoogle ? "594pt" : "110%";
        $w100 = $isGoogle ? "540pt" : "100%";
        $w85  = $isGoogle ? "459pt" : "85%";
        $w55  = $isGoogle ? "297pt" : "55%";
        $w50  = $isGoogle ? "270pt" : "50%";
        $w40  = $isGoogle ? "216pt" : "40%";
        $w34  = $isGoogle ? "184pt" : "34%";
        $w33  = $isGoogle ? "178pt" : "33%";
        $w30  = $isGoogle ? "162pt" : "30%";
        $w20  = $isGoogle ? "108pt" : "20%";
        $w15  = $isGoogle ? "81pt"  : "15%";
        
        $imgW600 = $isGoogle ? "540" : "600";
    @endphp

    @if ($datosGenerales->TITU_ID == 93)
        <div style="color: #cccccc; font-size: 24pt; font-weight: bold; text-align: center; margin-bottom: 20px;">
            *** DOCUMENTO NO OFICIAL ***
        </div>
    @endif

    <!-- ========================================== -->
    <!-- CABECERA PRINCIPAL                         -->
    <!-- ========================================== -->
    <table width="{{ $w110 }}" align="center" cellpadding="10" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; margin-bottom: 20px;">
        <tr>
            <td width="{{ $w30 }}" align="center" style="width: {{ $w30 }}; vertical-align: middle;">
                <img src="https://storage.googleapis.com/documentos-varios/LOGOS/logo_marn.png" width="160" alt="Logo MARN">
            </td>
            <td width="{{ $w50 }}" align="center" style="width: {{ $w50 }}; vertical-align: middle;">
                <h4 style="color: #030F4F; margin: 0; font-size: 11pt; font-weight: bold;">CATEGORIZACIÓN AMBIENTAL DEL PROYECTO</h4>
                
                <!-- Caja N3: Borde limpio, sin fondo rayado -->
                <div style="border: 1px solid #030F4F; border-radius: 8px; padding: 8px 12px; margin-top: 10px; margin-bottom: 10px; display: inline-block; font-weight: bold; font-size: 11pt; color: #000; text-align: center;">
                    EN TRÁMITE-REQUERIMIENTO DE DOCUMENTACIÓN
                </div>

                <p style="margin: 0; font-size: 10pt;">Fecha Emisión: {{ \Carbon\Carbon::parse($datosGenerales->PROY_FCREACION)->format('d/m/Y') }}</p>
            </td>
            <td width="{{ $w20 }}" align="center" style="width: {{ $w20 }}; vertical-align: middle;">
                <!-- Celda vacía reservada para pegar el código QR manualmente -->
            </td>
        </tr>
    </table>

    <!-- ========================================== -->
    <!-- 1. DATOS GENERALES                         -->
    <!-- ========================================== -->
    <div style="margin-bottom: 20px;">
        @php
            $identificadorCorto = $datosGenerales->PROY_INICIALIDENTIFICADOR . $datosGenerales->PROY_IDENTIFICADOR . "-" . $datosGenerales->PROY_ANIOIDENTIFICADOR;
        @endphp
        <p style="margin-bottom: 12px;"><strong style="color: #030F4F; font-size: 11pt;">CATN3-{{ $datosGenerales->PROY_IDENTIFICADOR }}-{{ $identificadorCorto }}</strong></p>
        
        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Nombre del proyecto:</strong> {{ $datosGenerales->PROY_NOMBRE }}</p>
        
        <p style="text-align: justify; margin-bottom: 8px;"><strong style="color: #030F4F;">Descripción:</strong> {{ $datosGenerales->PROY_DESCRIPCION }}</p>
        
        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Titular:</strong> {{ $titular->TITU_NOMBRE }}</p>

        <p style="text-align: justify; margin-bottom: 8px;">
            <strong style="color: #030F4F;">Dirección:</strong> {{ $datosGenerales->PROY_DIRECCION }} &nbsp;&nbsp;
            <strong style="color: #030F4F;">Distrito:</strong> {{ $municipio->MUNI_NOMBRE ?? '' }} &nbsp;&nbsp;
            <strong style="color: #030F4F;">Departamento:</strong> {{ $departamento->DEPA_NOMBRE ?? '' }}
        </p>

        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Monto:</strong> ${{ number_format($datosGenerales->PROY_MONTO, 2) }}</p>
        
        <p style="margin-bottom: 15px;"><strong style="color: #030F4F;">Actividad:</strong> {{ collect($detalleIna)->pluck('ACTIVIDAD')->implode(', ') }}</p>

        <p style="text-align: justify; margin-bottom: 15px;">
            Con base en la información proporcionada a través del Formulario Ambiental, se le comunica que su proyecto, ha sido
            categorizado como <strong style="color: #030F4F;">Nivel 3 (N3) Proyectos con Impacto Ambiental Potencial moderado o alto (PIAMA)</strong>, conforme a la
            Categorización Ambiental de Proyectos 2025, en consecuencia, se adjuntan los Términos de Referencia (TDR) correspondientes,
            de conformidad al reporte que contiene la información específica para su proyecto, el cual tendrá una vigencia de un (1) año, a fin
            de elaborar el Estudio de Impacto Ambiental (EsIA). Este documento técnico deberá ser presentado ante este Ministerio o
            autoridad competente, conforme a los requerimientos técnicos y legales establecidos en la normativa vigente, con el fin de dar
            continuidad al procedimiento correspondiente y permitir el análisis y/o evaluación técnica de la documentación presentada.
        </p>

        <p style="margin-top: 15px; margin-bottom: 25px;">
            <strong style="color: #030F4F;">Etapas consideradas para el proyecto:</strong>&nbsp;&nbsp;&nbsp;
            <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->RPREPARACION_TERRENO == 1 ? '&#9745;' : '&#9744;' !!}</span> Ubicación &nbsp;&nbsp;&nbsp;
            <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->RCONSTRUCCION == 1 ? '&#9745;' : '&#9744;' !!}</span> Funcionamiento &nbsp;&nbsp;&nbsp;
            <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->CIERRE == 1 ? '&#9745;' : '&#9744;' !!}</span> Cierre
        </p>
    </div>

    <!-- ========================================== -->
    <!-- 2. TABLA DE RESULTADOS OBTENIDOS           -->
    <!-- ========================================== -->
    <h2 align="center" style="text-align: center; color: #030F4F; font-size: 14pt; margin-bottom: 10px;">Resumen de los resultados obtenidos</h2>
    <table width="{{ $w110 }}" align="center" cellpadding="8" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; text-align: center; margin-bottom: 30px;">
        <tr style="background-color: #f4f4f4;">
            <td width="{{ $w20 }}" style="width: {{ $w20 }}; color: #030F4F;"><b>Índice de la<br>Naturaleza<br>de la Actividad<br><span style="font-size: 8pt; font-weight: normal;">(INA)</span></b></td>
            <td width="{{ $w20 }}" style="width: {{ $w20 }}; color: #030F4F;"><b>Índice de<br>Significancia<br>Ambiental<br><span style="font-size: 8pt; font-weight: normal;">(ISA)</span></b></td>
            <td width="{{ $w20 }}" style="width: {{ $w20 }}; color: #030F4F;"><b>Índice de<br>Potencial de<br>Impacto<br>Ambiental<br><span style="font-size: 8pt; font-weight: normal;">(PIA)</span></b></td>
            <td width="{{ $w20 }}" style="width: {{ $w20 }}; color: #030F4F;"><b>Relevancia de<br>Impacto<br>Ambiental<br><span style="font-size: 8pt; font-weight: normal;">(RIA)</span></b></td>
            <td width="{{ $w20 }}" style="width: {{ $w20 }}; color: #030F4F;"><b>Categorización<br>Ambiental<br>del Proyecto<br><span style="font-size: 8pt; font-weight: normal;">(Categoría)</span></b></td>
        </tr>
        <tr>
            <td>
                <span style="color: #555; font-size: 9pt;">Índice</span><br><br>
                <span style="font-size: 16pt; font-weight: bold;">{{ $inaProyecto }}</span>
            </td>
            <td>
                <span style="color: #555; font-size: 9pt;">Índice</span><br><br>
                <span style="font-size: 16pt; font-weight: bold;">{{ $isaProyecto }}</span>
            </td>
            <td>
                <span style="color: #555; font-size: 9pt;">Índice</span><br><br>
                <span style="font-size: 16pt; font-weight: bold;">{{ $piaProyecto }}</span>
            </td>
            <td>
                <span style="color: #555; font-size: 9pt;">Resultado</span><br><br>
                <span style="font-size: 16pt; font-weight: bold;">{{ $ria }}</span>
            </td>
            <td style="background-color: #f8f9fa;">
                <span style="color: #555; font-size: 9pt;">Resultado</span><br><br>
                <span style="font-size: 18pt; font-weight: bold; color: #030F4F;">{{ $categorizacion }}</span>
            </td>
        </tr>
    </table>

    <!-- ========================================== -->
    <!-- 3. FIRMA Y NOTAS FINALES                   -->
    <!-- ========================================== -->
    <div style="margin-top: 20px;">
        <p style="text-align: right; margin-bottom: 80px;">Atentamente,</p>
        
        <p align="right" style="margin: 0; font-size: 11pt; text-align: right;">
            Arq. Carlos Andrés Shonenberg Llach<br>
            Director General de Evaluación y Cumplimiento Ambiental<br>
            Ministerio de Medio Ambiente y Recursos Naturales
        </p>

        <p style="font-weight: bold; margin-top: 40px; margin-bottom: 5px;">Nota:</p>
        <p style="text-align: justify; font-size: 8.5pt; color: #333; margin-top: 0;">
            El Ministerio de Medio Ambiente y Recursos Naturales, o la autoridad competente, podrá solicitar información adicional a la requerida en esta nota si se identifican componentes o aspectos ambientales que no hayan sido declarados por el Titular, en función de las características particulares y específicas del proyecto. Se aclara que este documento no constituye, en ningún caso, una autorización, permiso o licencia ambiental para el inicio de actividades del proyecto y no tendrá validez sin sus anexos y firmas correspondientes, ni exime al Titular del cumplimiento de la normativa vigente, así como de los trámites, autorizaciones o requisitos que deban gestionarse ante otras instituciones competentes.
        </p>
    </div>

    <!-- ========================================== -->
    <!-- PÁGINA 2 EN ADELANTE: ANEXOS Y TABLAS      -->
    <!-- ========================================== -->
    
    <br clear="all" style="page-break-before: always;" />

    <h2 align="center" style="font-size: 16pt; color: #030F4F; text-align: center; margin-top: 0;">ANEXO</h2>

    @if(isset($mapasUrls) && $mapasUrls['mapa_satelite_url'])
        <div align="center" style="text-align: center; margin-bottom: 20px;">
            <img src="{{ $mapasUrls['mapa_satelite_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa de Ubicación Satelital">
        </div>
    @endif

    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-bottom: 10px;">Ubicación Geoespacial y Vértices del Polígono:</h3>
    
    @php
        $cadenaLimpia = str_replace(['(', ')', ' '], '', $datosGenerales->PROY_UBICACION);
        $arrayDatos = explode(',', $cadenaLimpia);
        $totalComponentes = count($arrayDatos);
        $totalVertices = floor($totalComponentes / 2); 
        $limiteVisualizacion = 20; 
        $esListaCompleta = ($totalVertices <= $limiteVisualizacion);
    @endphp
    
    <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
        <tr style="background-color: #f4f4f4;">
            <td width="{{ $w40 }}" style="width: {{ $w40 }}; color: #030F4F; font-weight: bold; text-align: center;">Descripción / Punto</td>
            <td width="{{ $w30 }}" style="width: {{ $w30 }}; color: #030F4F; font-weight: bold; text-align: center;">Latitud</td>
            <td width="{{ $w30 }}" style="width: {{ $w30 }}; color: #030F4F; font-weight: bold; text-align: center;">Longitud</td>
        </tr>
        @if($esListaCompleta)
            @for ($i = 0; $i < $totalVertices; $i++)
                @php
                    $posLat = $i * 2;
                    $posLon = $posLat + 1;
                    $lat = $arrayDatos[$posLat] ?? '-';
                    $lon = $arrayDatos[$posLon] ?? '-';
                    $etiqueta = "Vértice " . ($i + 1);
                    if($i == 0) $etiqueta .= " (Inicio)";
                    if($i == $totalVertices - 1) $etiqueta .= " (Cierre)";
                @endphp
                <tr>
                    <td align="center" style="color: #030F4F;">{{ $etiqueta }}</td>
                    <td align="center">{{ trim($lat) }}</td>
                    <td align="center">{{ trim($lon) }}</td>
                </tr>
            @endfor
        @else
            @php
                $indices = [
                    0, floor($totalVertices * 0.25), floor($totalVertices * 0.50), floor($totalVertices * 0.75), $totalVertices - 1
                ];
                $etiquetas = [
                    "Vértice Inicial (Punto 0)", "Referencia al 25% del trazo", "Referencia al 50% (Punto Medio)", "Referencia al 75% del trazo", "Vértice de Cierre"
                ];
            @endphp
            @foreach($indices as $k => $indice)
                @php
                    $posLat = $indice * 2;
                    $posLon = $posLat + 1;
                    $lat = $arrayDatos[$posLat] ?? '-';
                    $lon = $arrayDatos[$posLon] ?? '-';
                @endphp
                <tr>
                    <td align="center" style="color: #030F4F;"><strong>{{ $etiquetas[$k] }}</strong></td>
                    <td align="center">{{ trim($lat) }}</td>
                    <td align="center">{{ trim($lon) }}</td>
                </tr>
            @endforeach
        @endif
    </table>
    <p style="font-size: 8pt; color: #666; text-align: justify; margin-top: 5px;">
        <strong>Nota Técnica:</strong> El polígono del proyecto está constituido por un total de <strong>{{ number_format($totalVertices) }} vértices</strong>.
        @if(!$esListaCompleta) 
            Debido a la alta complejidad y extensión del trazo (ej. infraestructura lineal o polígonos complejos), 
            la tabla anterior presenta una <strong>muestra representativa y equidistante</strong> para identificación legal. 
            La geometría completa se encuentra resguardada digitalmente en el expediente del Sistema de Evaluación Ambiental (SEA).
        @else 
            Se detalla la totalidad de los vértices que componen el área del proyecto declarado. 
        @endif
    </p>

    <!-- DETALLES INA -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Detalle de Índices INA - Naturaleza de Actividad</h2>
    @foreach ($detalleIna as $item)
        <p style="margin-bottom: 5px;"><strong style="color: #030F4F;">Actividad:</strong> {{ $item['ACTIVIDAD'] }}</p>
        <p style="margin-top: 0;"><strong style="color: #030F4F;">Grupo:</strong> {{ $item['GRUPO'] }} &nbsp; | &nbsp; <strong style="color: #030F4F;">Clase:</strong> {{ $item['CLASE'] }}</p>

        @if ($item['tipo'] === 'con_indices')
            <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
                <tr style="background-color: #f4f4f4;">
                    <td width="{{ $w85 }}" style="width: {{ $w85 }}; color: #030F4F; font-weight: bold;">Índice</td>
                    <td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td>
                </tr>
                @foreach ($item['indices'] as $indice)
                    <tr>
                        <td>{{ $indice['INDICE'] }}</td>
                        <td align="center" style="text-align: center;">{{ $indice['PONDERACION'] }}</td>
                    </tr>
                @endforeach
            </table>
        @elseif ($item['tipo'] === 'valor_directo')
            <p style="font-style: italic; color: #555;">Valor calculado directamente.</p>
            <p style="margin-bottom: 20px;"><strong style="color: #030F4F;">Ponderación:</strong> {{ $item['VALOR'] }}</p>
        @endif
    @endforeach

    <!-- DETALLES PIA -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Índice Potencial de Impacto Ambiental</h2>
    @foreach ($detallePia as $categoria => $escenarios)
        <p style="margin-top: 20px;"><strong style="color: #030F4F;">CEIA:</strong> {{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
            <tr style="background-color: #f4f4f4;">
                <td width="{{ $w85 }}" style="width: {{ $w85 }}; color: #030F4F; font-weight: bold;">Escenario</td>
                <td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td>
            </tr>
            @foreach ($escenarios as $escenario)
                <tr>
                    <td>{{ $escenario['ESCENARIO'] }}</td>
                    <td align="center" style="text-align: center;">{{ $escenario['VALOR'] }}</td>
                </tr>
            @endforeach
        </table>
    @endforeach

    <!-- DETALLES ISA -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Índice de Significancia Ambiental</h2>
    
    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-top: 20px;">Conservan Atributos del Paisaje</h3>
    @forelse ($conservanIsa as $categoria => $items)
        <p style="font-weight: bold; margin-bottom: 5px;">{{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
            <tr style="background-color: #f4f4f4;">
                <td width="{{ $w55 }}" style="width: {{ $w55 }}; color: #030F4F; font-weight: bold;">Subactividad</td>
                <td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Área Polígono</td>
                <td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">% Área</td>
                <td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td>
            </tr>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->SUBACTIVIDAD }}</td>
                    <td align="center">{{ $item->AREA }}</td>
                    <td align="center">{{ $item->PORCENTAJE_AREA }}</td>
                    <td align="center">{{ $item->VALOR }}</td>
                </tr>
            @endforeach
        </table>
    @empty
        <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic; margin-bottom: 20px;">No se aplicó este criterio.</div>
    @endforelse

    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-top: 30px;">No Conservan Atributos del Paisaje</h3>
    @forelse ($noConservanIsa as $categoria => $items)
        <p style="font-weight: bold; margin-bottom: 5px;">{{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
            <tr style="background-color: #f4f4f4;">
                <td width="{{ $w33 }}" style="width: {{ $w33 }}; color: #030F4F; font-weight: bold; text-align: center;">Área Polígono</td>
                <td width="{{ $w33 }}" style="width: {{ $w33 }}; color: #030F4F; font-weight: bold; text-align: center;">% Área</td>
                <td width="{{ $w34 }}" style="width: {{ $w34 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td>
            </tr>
            @foreach ($items as $item)
                <tr>
                    <td align="center">{{ $item->AREA }}</td>
                    <td align="center">{{ $item->PORCENTAJE_AREA }}</td>
                    <td align="center">{{ $item->VALOR }}</td>
                </tr>
            @endforeach
        </table>
    @empty
        <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic; margin-bottom: 20px;">No se aplicó este criterio.</div>
    @endforelse

    <!-- DOCUMENTACIÓN TÉCNICA REQUERIDA -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Documentos técnicos Requeridos</h2>
    @forelse ($documentosTecnicos as $aspecto => $items)
        <p style="margin-top: 15px;"><strong style="color: #030F4F;">Aspecto:</strong> {{ $aspecto }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
            <tr style="background-color: #f4f4f4;">
                <td style="color: #030F4F; font-weight: bold; text-align: center;">Nombre del Documento</td>
            </tr>
            @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item)
                <tr>
                    <td align="center">{{ $item->NOMBRE_DOCUMENTO }}</td>
                </tr>
            @endforeach
        </table>
    @empty
        <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se encontraron documentos técnicos para este proyecto.</div>
    @endforelse

    <!-- REQUISITOS LEGALES -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Requisitos legales y factibilidades</h2>
    @forelse ($requisitosLegalesFactibilidades as $requisito => $items)
        <p style="border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-bottom: 10px;"><strong style="color: #030F4F;">Requisito:</strong> {{ $requisito }}</p>
    @empty
        <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se encontraron requisitos legales para este proyecto.</div>
    @endforelse

    <!-- ESTUDIO DE IMPACTO AMBIENTAL (EXCLUSIVO N3) -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Estudio de impacto ambiental</h2>
    <div style="width: {{ $w110 }}; margin: 0 auto;">
        @forelse ($estudioImpactoAmbiental as $estudio => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>Requisito:</strong> {{ $estudio }}</p>
                <p><strong>Términos de referencia:</strong></p>
                <a href="https://appsdec.ambiente.gob.sv/docs/T%C3%89RMINOS%20DE%20REFERENCIA%20GENERALES_APROBADOS.pdf" target="_blank" style="color: #0000EE; text-decoration: underline;">Descargue en el siguiente enlace</a>
                
                <p style="margin-top: 10px;"><strong>Instrucciones:</strong> Completar atendiendo los formatos mostrados en el ANEXO 3, disponibles en:</p>
                <a href="https://appsdec.ambiente.gob.sv/docs/GU%C3%8DA%20T%C3%89CNICA%20PARA%20EL%20AN%C3%81LISIS%20Y%20EVALUACI%C3%93N%20AMBIENTAL%20APROBADA%20.pdf" target="_blank" style="color: #0000EE; text-decoration: underline;">Guía Técnica para la Elaboración del Programa de Manejo Ambiental (PMA) y Planes de Gestión Ambiental (PGA)</a>
            </div>
            <hr>
        @empty
            <p style="margin-bottom: 10px;"><strong style="color: #030F4F;">Requisito:</strong> Estudio de Impacto Ambiental</p>
            <p><a href="https://appsdec.ambiente.gob.sv/docs/3Terminos.pdf" target="_blank">Descargar TDR</a></p>
        @endforelse
    </div>

    <!-- ÁREAS ISA INTERCEPTADAS (MAPA FINAL) -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Áreas ISA Interceptadas por Polígono</h2>
    @if(!empty($categoriasIsa))
        @foreach($categoriasIsa as $elemento)
            <div style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                <p style="margin: 5px 0;"><strong style="color: #030F4F;">Categoría:</strong> {{ $elemento['categoria'] }}</p>
                <p style="margin: 5px 0;"><strong style="color: #030F4F;">Porcentaje:</strong> {{ $elemento['porcentaje'] }}%</p>
            </div>
        @endforeach
    @else
        <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se han interceptado áreas ISA por polígono.</div>
    @endif

    <!-- MAPAS (SOLICITADOS ORIGINALMENTE EN N3) -->
    @if(isset($mapasUrls) && ($mapasUrls['mapa_isa_url'] || $mapasUrls['mapa_ubicacion_url']))
        <br clear="all" style="page-break-before: always;" />
        <h2 align="center" style="color: #030F4F; text-align: center;">Anexos: Mapas del Proyecto</h2>
        
        @if(isset($mapasUrls['mapa_isa_url']))
            <h4 align="center" style="text-align: center; font-size: 11pt; color: #030F4F; margin-top: 20px;">Mapa de Significancia Ambiental (ISA)</h4>
            <div align="center" style="text-align: center;">
                <img src="{{ $mapasUrls['mapa_isa_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa ISA">
            </div>
        @endif

        @if(isset($mapasUrls['mapa_ubicacion_url']))
            <h4 align="center" style="text-align: center; font-size: 11pt; color: #030F4F; margin-top: 30px;">Mapa de Ubicación</h4>
            <div align="center" style="text-align: center;">
                <img src="{{ $mapasUrls['mapa_ubicacion_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa Ubicación">
            </div>
        @endif
    @endif

</body>
</html>