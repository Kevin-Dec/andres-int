<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorización Ambiental N2</title>
    <style>@page { margin: 30pt 30pt 40pt 40pt; }</style>
</head>
<body style="font-family: 'Arial', sans-serif; font-size: 10pt; color: #000; line-height: 1.4;">
    @php
        $isGoogle = isset($esGoogleDoc) && $esGoogleDoc;
        $w110 = $isGoogle ? "594pt" : "110%"; $w100 = $isGoogle ? "540pt" : "100%";
        $w85 = $isGoogle ? "459pt" : "85%"; $w55 = $isGoogle ? "297pt" : "55%";
        $w50 = $isGoogle ? "270pt" : "50%"; $w40 = $isGoogle ? "216pt" : "40%";
        $w34 = $isGoogle ? "184pt" : "34%"; $w33 = $isGoogle ? "178pt" : "33%";
        $w30 = $isGoogle ? "162pt" : "30%"; $w20 = $isGoogle ? "108pt" : "20%";
        $w15 = $isGoogle ? "81pt" : "15%"; $imgW600 = $isGoogle ? "540" : "600";
    @endphp

    @if ($datosGenerales->TITU_ID == 93)
        <div style="color: #cccccc; font-size: 24pt; font-weight: bold; text-align: center; margin-bottom: 20px;">*** DOCUMENTO NO OFICIAL ***</div>
    @endif

    <table width="{{ $w110 }}" align="center" cellpadding="10" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; margin-bottom: 20px;">
        <tr>
            <td width="{{ $w30 }}" align="center" style="width: {{ $w30 }}; vertical-align: middle;">
                <img src="https://storage.googleapis.com/documentos-varios/LOGOS/logo_marn.png" width="160" alt="Logo MARN">
            </td>
            <td width="{{ $w50 }}" align="center" style="width: {{ $w50 }}; vertical-align: middle;">
                <h4 style="color: #030F4F; margin: 0; font-size: 11pt; font-weight: bold;">CATEGORIZACIÓN AMBIENTAL DEL PROYECTO</h4>
                <p style="margin: 10px 0 0 0; font-size: 10pt;">Fecha Emisión: {{ \Carbon\Carbon::parse($datosGenerales->PROY_FCREACION)->format('d/m/Y') }}</p>
            </td>
            <td width="{{ $w20 }}" align="center" style="width: {{ $w20 }}; vertical-align: middle;"></td>
        </tr>
    </table>

    <div style="margin-bottom: 20px;">
        <p style="margin-bottom: 12px;"><strong style="color: #030F4F; font-size: 11pt;">CATN2-{{ $datosGenerales->PROY_IDENTIFICADOR }}-{{ $datosGenerales->PROY_INICIALIDENTIFICADOR }}{{ $datosGenerales->PROY_IDENTIFICADOR }}-{{ $datosGenerales->PROY_ANIOIDENTIFICADOR }}</strong></p>
        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Nombre del proyecto:</strong> {{ $datosGenerales->PROY_NOMBRE }}</p>
        <p style="text-align: justify; margin-bottom: 8px;"><strong style="color: #030F4F;">Descripción:</strong> {{ $datosGenerales->PROY_DESCRIPCION }}</p>
        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Titular:</strong> {{ $titular->TITU_NOMBRE }}</p>
        <p style="text-align: justify; margin-bottom: 8px;"><strong style="color: #030F4F;">Dirección:</strong> {{ $datosGenerales->PROY_DIRECCION }} &nbsp;&nbsp; <strong style="color: #030F4F;">Distrito:</strong> {{ $municipio->MUNI_NOMBRE ?? '' }} &nbsp;&nbsp; <strong style="color: #030F4F;">Departamento:</strong> {{ $departamento->DEPA_NOMBRE ?? '' }}</p>
        <p style="margin-bottom: 8px;"><strong style="color: #030F4F;">Monto:</strong> ${{ number_format($datosGenerales->PROY_MONTO, 2) }}</p>
        <p style="margin-bottom: 15px;"><strong style="color: #030F4F;">Actividad:</strong> {{ collect($detalleIna)->pluck('ACTIVIDAD')->implode(', ') }}</p>
        <p style="text-align: justify; margin-bottom: 15px;">Con base en la información proporcionada... ha sido categorizado como <strong>Nivel 2 (N2) Proyectos con Impacto Ambiental Potencial Leve (PIAL)</strong>... adjunta reporte... información técnica deberá ser presentada...</p>
        <p style="margin-top: 15px; margin-bottom: 25px;"><strong style="color: #030F4F;">Etapas consideradas:</strong> <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->RPREPARACION_TERRENO == 1 ? '&#9745;' : '&#9744;' !!}</span> Ubicación <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->RCONSTRUCCION == 1 ? '&#9745;' : '&#9744;' !!}</span> Funcionamiento <span style="font-size: 14pt; color: #000;">{!! $datosGenerales->CIERRE == 1 ? '&#9745;' : '&#9744;' !!}</span> Cierre</p>
    </div>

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
            <td><span style="color: #555; font-size: 9pt;">Índice</span><br><br><span style="font-size: 16pt; font-weight: bold;">{{ $inaProyecto }}</span></td>
            <td><span style="color: #555; font-size: 9pt;">Índice</span><br><br><span style="font-size: 16pt; font-weight: bold;">{{ $isaProyecto }}</span></td>
            <td><span style="color: #555; font-size: 9pt;">Índice</span><br><br><span style="font-size: 16pt; font-weight: bold;">{{ $piaProyecto }}</span></td>
            <td><span style="color: #555; font-size: 9pt;">Resultado</span><br><br><span style="font-size: 16pt; font-weight: bold;">{{ $ria }}</span></td>
            <td style="background-color: #f8f9fa;"><span style="color: #555; font-size: 9pt;">Resultado</span><br><br><span style="font-size: 18pt; font-weight: bold; color: #030F4F;">{{ $categorizacion }}</span></td>
        </tr>
    </table>

    <div style="margin-top: 20px;">
        <p style="text-align: right; margin-bottom: 80px;">Atentamente,</p>
        <p align="right" style="margin: 0; font-size: 11pt; text-align: right;">Director General de Evaluación y Cumplimiento Ambiental</p>
        <p style="font-weight: bold; margin-top: 40px; margin-bottom: 5px;">Nota:</p>
        <p style="text-align: justify; font-size: 8.5pt; color: #333; margin-top: 0;">El Ministerio... podrá solicitar información adicional... <strong style="color: red;">La presente no tendrá validez sin sus anexos y firmas...</strong></p>
    </div>

    <!-- ANEXO -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="font-size: 16pt; color: #030F4F; text-align: center; margin-top: 0;">ANEXO</h2>
    
   
   
   @if(isset($mapasUrls) && $mapasUrls['mapa_ubicacion_url'])
        <div align="center" style="text-align: center; margin-bottom: 20px;">
            <img src="{{ $mapasUrls['mapa_ubicacion_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa ubicación">
        </div>
    @endif

    

    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-bottom: 10px;">Ubicación Geoespacial y Vértices del Polígono:</h3>
    @php
        $cadenaLimpia = str_replace(['(', ')', ' '], '', $datosGenerales->PROY_UBICACION);
        $arrayDatos = explode(',', $cadenaLimpia);
        $totalVertices = floor(count($arrayDatos) / 2); 
        $esListaCompleta = ($totalVertices <= 20);
    @endphp
    <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
        <tr style="background-color: #f4f4f4;">
            <td width="{{ $w40 }}" style="width: {{ $w40 }}; color: #030F4F; font-weight: bold; text-align: center;">Descripción / Punto</td>
            <td width="{{ $w30 }}" style="width: {{ $w30 }}; color: #030F4F; font-weight: bold; text-align: center;">Latitud</td>
            <td width="{{ $w30 }}" style="width: {{ $w30 }}; color: #030F4F; font-weight: bold; text-align: center;">Longitud</td>
        </tr>
        @if($esListaCompleta)
            @for ($i = 0; $i < $totalVertices; $i++)
                @php $lat = $arrayDatos[$i * 2] ?? '-'; $lon = $arrayDatos[($i * 2) + 1] ?? '-'; @endphp
                <tr><td align="center" style="color: #030F4F;">{{ $i == 0 ? "Vértice 1 (Inicio)" : ($i == $totalVertices-1 ? "Vértice ".($i+1)." (Cierre)" : "Vértice ".($i+1)) }}</td><td align="center">{{ trim($lat) }}</td><td align="center">{{ trim($lon) }}</td></tr>
            @endfor
        @else
            @php $indices = [0, floor($totalVertices * 0.25), floor($totalVertices * 0.50), floor($totalVertices * 0.75), $totalVertices - 1]; $labels = ["Inicio", "25%", "Medio", "75%", "Cierre"]; @endphp
            @foreach($indices as $k => $idx)
                @php $lat = $arrayDatos[$idx * 2] ?? '-'; $lon = $arrayDatos[($idx * 2) + 1] ?? '-'; @endphp
                <tr><td align="center" style="color: #030F4F;"><strong>{{ $labels[$k] }}</strong></td><td align="center">{{ trim($lat) }}</td><td align="center">{{ trim($lon) }}</td></tr>
            @endforeach
        @endif
    </table>
    <p style="font-size: 8pt; color: #666; text-align: justify; margin-top: 5px;"><strong>Nota Técnica:</strong> El polígono está constituido por {{ number_format($totalVertices) }} vértices. @if(!$esListaCompleta) Se muestra una muestra representativa. @endif</p>

    <!-- DETALLES INA -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Detalle de Índices INA - Naturaleza de Actividad</h2>
    @foreach ($detalleIna as $item)
        <p style="margin-bottom: 5px;"><strong style="color: #030F4F;">Actividad:</strong> {{ $item['ACTIVIDAD'] }}</p>
        <p style="margin-top: 0;"><strong style="color: #030F4F;">Grupo:</strong> {{ $item['GRUPO'] }} | <strong style="color: #030F4F;">Clase:</strong> {{ $item['CLASE'] }}</p>
        @if ($item['tipo'] === 'con_indices')
            <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
                <tr style="background-color: #f4f4f4;"><td width="{{ $w85 }}" style="width: {{ $w85 }}; color: #030F4F; font-weight: bold;">Índice</td><td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td></tr>
                @foreach ($item['indices'] as $indice) <tr><td>{{ $indice['INDICE'] }}</td><td align="center" style="text-align: center;">{{ $indice['PONDERACION'] }}</td></tr> @endforeach
            </table>
        @elseif ($item['tipo'] === 'valor_directo')
            <p style="font-style: italic; color: #555;">Valor calculado directamente. <strong>Ponderación:</strong> {{ $item['VALOR'] }}</p>
        @endif
    @endforeach

    <!-- DETALLES PIA -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Índice Potencial de Impacto Ambiental</h2>
    @foreach ($detallePia as $categoria => $escenarios)
        <p style="margin-top: 20px;"><strong style="color: #030F4F;">CEIA:</strong> {{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
            <tr style="background-color: #f4f4f4;"><td width="{{ $w85 }}" style="width: {{ $w85 }}; color: #030F4F; font-weight: bold;">Escenario</td><td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td></tr>
            @foreach ($escenarios as $escenario) <tr><td>{{ $escenario['ESCENARIO'] }}</td><td align="center" style="text-align: center;">{{ $escenario['VALOR'] }}</td></tr> @endforeach
        </table>
    @endforeach

    <!-- DETALLES ISA -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Índice de Significancia Ambiental</h2>
    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-top: 20px;">Conservan Atributos del Paisaje</h3>
    @forelse ($conservanIsa as $categoria => $items)
        <p style="font-weight: bold; margin-bottom: 5px;">{{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
            <tr style="background-color: #f4f4f4;"><td width="{{ $w55 }}" style="width: {{ $w55 }}; color: #030F4F; font-weight: bold;">Subactividad</td><td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Área Polígono</td><td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">% Área</td><td width="{{ $w15 }}" style="width: {{ $w15 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td></tr>
            @foreach ($items as $item) <tr><td>{{ $item->SUBACTIVIDAD }}</td><td align="center">{{ $item->AREA }}</td><td align="center">{{ $item->PORCENTAJE_AREA }}</td><td align="center">{{ $item->VALOR }}</td></tr> @endforeach
        </table>
    @empty <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic; margin-bottom: 20px;">No se aplicó este criterio.</div> @endforelse

    <h3 style="color: #030F4F; font-size: 11pt; font-weight: bold; margin-top: 30px;">No Conservan Atributos del Paisaje</h3>
    @forelse ($noConservanIsa as $categoria => $items)
        <p style="font-weight: bold; margin-bottom: 5px;">{{ $categoria }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt; margin-bottom: 20px;">
            <tr style="background-color: #f4f4f4;"><td width="{{ $w33 }}" style="width: {{ $w33 }}; color: #030F4F; font-weight: bold; text-align: center;">Área Polígono</td><td width="{{ $w33 }}" style="width: {{ $w33 }}; color: #030F4F; font-weight: bold; text-align: center;">% Área</td><td width="{{ $w34 }}" style="width: {{ $w34 }}; color: #030F4F; font-weight: bold; text-align: center;">Ponderación</td></tr>
            @foreach ($items as $item) <tr><td align="center">{{ $item->AREA }}</td><td align="center">{{ $item->PORCENTAJE_AREA }}</td><td align="center">{{ $item->VALOR }}</td></tr> @endforeach
        </table>
    @empty <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic; margin-bottom: 20px;">No se aplicó este criterio.</div> @endforelse

    <!-- DOCUMENTOS TÉCNICOS -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Documentos técnicos Requeridos</h2>
    @forelse ($documentosTecnicos as $aspecto => $items)
        <p style="margin-top: 15px;"><strong style="color: #030F4F;">Aspecto:</strong> {{ $aspecto }}</p>
        <table width="{{ $w110 }}" align="center" cellpadding="6" cellspacing="0" border="1" style="width: {{ $w110 }}; margin: 0 auto; border-collapse: collapse; border-color: #ccc; font-size: 9pt;">
            <tr style="background-color: #f4f4f4;"><td style="color: #030F4F; font-weight: bold; text-align: center;">Nombre del Documento</td></tr>
            @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item) <tr><td align="center">{{ $item->NOMBRE_DOCUMENTO }}</td></tr> @endforeach
        </table>
    @empty <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se encontraron documentos.</div> @endforelse

    <!-- REQUISITOS LEGALES -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Requisitos legales y factibilidades</h2>
    @forelse ($requisitosLegalesFactibilidades as $requisito => $items)
        <p style="border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-bottom: 10px;"><strong style="color: #030F4F;">Requisito:</strong> {{ $requisito }}</p>
    @empty <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se encontraron requisitos.</div> @endforelse

    <!-- NUEVA SECCIÓN: PLAN DE GESTIÓN AMBIENTAL (PGA) -->
    <h2 align="center" style="color: #030F4F; text-align: center; margin-top: 30px;">Plan de gestión ambiental (PGA)</h2>
    <div style="margin-bottom: 12px; text-align: justify; width: {{ $w110 }}; margin: 0 auto;">
        <p>
            <strong>Completar siguiendo las instrucciones establecidas en el ANEXO 3 de la “Guía Técnica para la Elaboración del Programa de Manejo Ambiental (PMA) y Planes de Gestión Ambiental (PGA)”, disponible en el siguiente enlace:</strong>
        </p>
        <p style="text-align: center;">
            <a href="https://appsdec.ambiente.gob.sv/docs/GU%C3%8DA%20T%C3%89CNICA%20PARA%20EL%20AN%C3%81LISIS%20Y%20EVALUACI%C3%93N%20AMBIENTAL%20APROBADA%20.pdf" target="_blank" style="color: #0000EE; text-decoration: underline;">
                Descargar Guía Técnica
            </a>
        </p>
    </div>

    <!-- ÁREAS Y MAPA ISA (AL FINAL) -->
    <br clear="all" style="page-break-before: always;" />
    <h2 align="center" style="color: #030F4F; text-align: center;">Áreas ISA Interceptadas por Polígono</h2>
    @if(!empty($categoriasIsa))
        @foreach($categoriasIsa as $elemento)
            <div style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                <p style="margin: 5px 0;"><strong style="color: #030F4F;">Categoría:</strong> {{ $elemento['categoria'] }}</p>
                <p style="margin: 5px 0;"><strong style="color: #030F4F;">Porcentaje:</strong> {{ $elemento['porcentaje'] }}%</p>
            </div>
        @endforeach
    @else <div style="background-color: #f9f9f9; padding: 10px; border: 1px solid #ccc; text-align: center; color: #666; font-style: italic;">No se han interceptado áreas ISA por polígono.</div> @endif

    @if(isset($mapasUrls) && isset($mapasUrls['mapa_isa_url']))
        <br><br>
        <h4 align="center" style="text-align: center; font-size: 11pt; color: #030F4F; margin-top: 20px;">Mapa de Significancia Ambiental (ISA)</h4>
        <div align="center" style="text-align: center;">
            <img src="{{ $mapasUrls['mapa_isa_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa ISA">
        </div>
    @endif

    @if(isset($mapasUrls['mapa_satelite_url']))
            <h4 align="center" style="text-align: center; font-size: 11pt; color: #030F4F; margin-top: 30px;">Mapa Satélital</h4>
            <div align="center" style="text-align: center;">
                <img src="{{ $mapasUrls['mapa_satelite_url'] }}" width="{{ $imgW600 }}" style="max-width: 100%; height: auto;" alt="Mapa Satélital">
            </div>
    @endif

</body>
</html>