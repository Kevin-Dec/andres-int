<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte del Proyecto</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
            position: relative;
            background-color: white;

        }

        h1, h2, h3 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 8px;
        }

        h1 {
            font-size: 22px;
        }

        h2 {
            font-size: 18px;
            margin-top: 18px;
        }

        h3 {
            font-size: 16px;
            margin-top: 12px;
        }

        .header, .footer {
            width: 100%;
            text-align: center;
            position: fixed;
        }


        .header.visible {
            display: block;
        }

        .footer {
            bottom: 10px;
            font-size: 10px;
            color: #999;
        }

        .watermark {
            position: fixed;
            top: 35%;
            left: 10%;
            font-size: 100px;
            color: #cccccc;
            opacity: 0.4;
            transform: rotate(-30deg);
            z-index: 1;
        }

        .logo {
            height: 80px;
            width:  100%;
        }

        .section {
            background-color: #fff;
            padding: 6px;
            margin: 0px 0;
            border-radius: 8px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%
        }

        .section-generales {
            background-color: #fff;
            padding: 6px;
            margin: 0px 0;
            border-radius: 8px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
            padding-top: 135px
        }

        .section p {
            margin: 3px 0;
        }

        .section table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 15px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #f4f4f4;
            font-weight: normal;
        }

        td {
            background-color: #fafafa;
        }

        hr {
            border: 0.5px solid #ddd;
            margin: 12px 0;
        }

        .empty-message {
            background-color: #f9f9f9;
            padding: 8px;
            text-align: center;
            font-style: italic;
            color: #888;
        }

        .page-break {
            page-break-before: always;
        }


        @page {
            margin-top: 8px;
            size: A4;
        }

        /* Estilos para la numeración de página */
        .page-number {
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 12px;
            color: #999;
            counter-increment: page;
        }

        .header {
            position: absolute;
            top: 0px;
            width: 100%;
            height: 50px;
            padding-bottom: 200px
        }


        body:first-of-type .header {
            display: block;
        }


        .section table {
            margin-top: 0;
        }

        body {
            counter-reset: page; /* Inicializa el contador de página */
        }



    </style>
    <script src="https://documentos-varios.s3.amazonaws.com/sea/jquery.qrcode.min.js" type="text/javascript"></script>
    <style>
        .contenedorqr {
            margin: 0;
            padding: 0;
            width:200px;
            padding-bottom:0px;

        }
    </style>

    <script>

        function generarQR() {

            var proyecto = document.getElementById('identificadorProyecto').textContent;
            var contenedor = "#contenedorqr" + proyecto;
                $(contenedor).qrcode({
                        text    : "https://seadec.ambiente.gob.sv/visualizador/" + proyecto,
                        render  : "canvas",
                        background : "#ffffff",
                        foreground : "#000000",
                        width : 200,
                        height: 200
                 });
        }

        generarQR();
    </script>
</head>
<body>

    <div class="header visible">
        <table width="100%">
            <tr>
                <td style="width: 40%">
                    <img src="https://storage.googleapis.com/documentos-varios/LOGOS/logo_marn.png" class="logo" alt="Logo Institucional">
                </td>
                <td style="width: 65%">
                    <h4 style="color: #030F4F">CATEGORIZACIÓN AMBIENTAL DEL PROYECTO</h4>

                    <div style="
                        border: 1px solid #030F4F;
                        border-radius: 10px;
                        padding: 10px 15px;
                        display: inline-block;
                        font-weight: bold;
                        font-size: 16px;
                        background-image: repeating-linear-gradient(
                            45deg,
                            #f2f2f2,
                            #f2f2f2 10px,
                            #ffffff 10px,
                            #ffffff 20px
                        );
                        color: #000;
                    ">
                        EN TRÁMITE-REQUERIMIENTO DE DOCUMENTACIÓN
                    </div>

                    <div>Fecha Emisión: {{ \Carbon\Carbon::create(2025, 5, 9)->format('d/m/Y') }}</div>
                </td>
                <td style="width: 25%">
                    <h4 id="qr">QR</h4>
                </td>
            </tr>
        </table>
    </div>

    @if ($datosGenerales->TITU_ID == 93)
        <div class="watermark">NO OFICIAL</div>
    @endif



    <!-- Contenido del reporte -->
    <div class="section-generales">
        <p><strong style="color: #030F4F">CATN3-{{$datosGenerales->PROY_IDENTIFICADOR}}-{{$datosGenerales->PROY_INICIALIDENTIFICADOR}}{{$datosGenerales->PROY_IDENTIFICADOR}}-{{$datosGenerales->PROY_ANIOIDENTIFICADOR}}</strong></p>
        <p><strong style="color: #030F4F">Nombre del proyecto:</strong> {{ $datosGenerales->PROY_NOMBRE }}</p>
        <p><strong style="color: #030F4F">Descripción:</strong> {{ $datosGenerales->PROY_DESCRIPCION }}</p>
        <p><strong style="color: #030F4F">Titular:</strong> {{ $titular->TITU_NOMBRE }}</p>

        <p>
            <strong style="color: #030F4F">Dirección:</strong> {{ $datosGenerales->PROY_DIRECCION }} &nbsp;&nbsp;
            <strong style="color: #030F4F">Distrito:</strong> {{ $municipio->MUNI_NOMBRE ?? '' }} &nbsp;&nbsp;
            <strong style="color: #030F4F">Departamento:</strong> {{ $departamento->DEPA_NOMBRE ?? '' }}
        </p>

        <p><strong style="color: #030F4F">Monto:</strong> ${{ number_format($datosGenerales->PROY_MONTO, 2) }}</p>
        <p><strong style="color: #030F4F">Actividad:</strong>{{ collect($detalleIna)->pluck('ACTIVIDAD')->implode(', ') }}</p>
        <p>
            Con base en la información proporcionada a través del Formulario Ambiental, se le comunica que su proyecto,
            ha sido categorizado como <strong>Nivel 3 (N3) Proyectos con Impacto Ambiental Potencial moderado o alto (PIAMA)</strong>,
            conforme a la Categorización Ambiental de Proyectos 2025, en consecuencia, se adjuntan los Términos de Referencia (TDR) correspondientes,
            de conformidad al reporte que contiene la información específica para su proyecto, el cual tendrá una vigencia de un (1) año, a fin de elaborar el Estudio de Impacto Ambiental (EsIA).
            Este documento técnico deberá ser presentado ante este Ministerio o autoridad competente, conforme a los requerimientos técnicos y legales establecidos en la normativa vigente,
            con el fin de dar continuidad al procedimiento correspondiente y permitir el análisis y/o evaluación técnica de la documentación presentada.
        </p>

            <p>
        <strong style="color: #030F4F">Etapas consideradas para el proyecto:</strong>&nbsp;&nbsp;


        <input type="checkbox"
            style="vertical-align: bottom;"
            id="requierePreparacionTerreno"
            name="requierePreparacionTerreno"
            value="1"
            @if($datosGenerales->RPREPARACION_TERRENO == 1) checked @endif
            disabled>
            Ubicación&nbsp;&nbsp;

        <input type="checkbox"
            style="vertical-align: bottom;"
            id="requiereConstruccion"
            name="requiereConstruccion"
            value="1"
            @if($datosGenerales->RCONSTRUCCION == 1) checked @endif
            disabled>
            Funcionamiento&nbsp;&nbsp;

        <input type="checkbox"
            style="vertical-align: bottom;"
            id="cierre"
            name="cierre"
            value="1"
            @if($datosGenerales->CIERRE == 1) checked @endif
            disabled>
            Cierre
    </p>
    </div>
    <div class="section">
        <h2 style="color: #030F4F">Resumen de los resultados obtenidos </h2>
        <div class="col-md-12 mt-4">
            <table class="table table-bordered text-center align-middle" style="font-size: 14px;">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th style="color: #030F4F"><strong>Indice de la Naturaleza<br>de la Actividad<br><small style="color: #030F4F">(INA)</small></strong></th>
                        <th style="color: #030F4F"><strong>Indice de Significancia<br>Ambiental<br><small style="color: #030F4F">(ISA)</small></strong></th>
                        <th style="color: #030F4F"><strong>Indice de Potencial de<br>Impacto Ambiental<br><small style="color: #030F4F">(PIA)</small></strong></th>
                        <th style="color: #030F4F"><strong>Relevancia de Impacto<br>Ambiental<br><small style="color: #030F4F">(RIA)</small></strong></th>
                        <th style="color: #030F4F"><strong>Categorización Ambiental<br>del Proyecto<br><small style="color: #030F4F">(Categoría)</small></strong></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div><small>Índice</small></div>
                            <h2>{{$inaProyecto}}</h3>
                        </td>
                        <td>
                            <div><small>Índice</small></div>
                            <h2>{{$isaProyecto}}</h3>
                        </td>
                        <td>
                            <div><small>Índice</small></div>
                            <h2>{{$piaProyecto}}</h3>
                        </td>
                        <td>
                            <div><small>Resultado</small></div>
                            <h2>{{$ria}}</h3>
                        </td>
                        <td>
                            <div><small>Resultado</small></div>
                            <strong><h1 style="color: #030F4F">{{$categorizacion}}</h1></strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p style="text-align: right;">Atentamente,</p>
        <br><br>
        <p style="text-align: right;">
            Arq. Carlos Andrés Shonenberg Llach<br>
            Director General de Evaluación y Cumplimiento Ambiental<br>
            Ministerio de Medio Ambiente y Recursos Naturales
        </p>
        <h4>Nota:</h4>
        <p style="font-size: 11px;">
            El Ministerio de Medio Ambiente y Recursos Naturales, o la autoridad competente, podrá solicitar información adicional a
            la requerida en esta nota si se identifican componentes o aspectos ambientales que no hayan sido declarados por el Titular,
            en función de las características particulares y específicas del proyecto.
            Se aclara que este documento no constituye, en ningún caso, una autorización, permiso o licencia ambiental para el inicio de
            actividades del proyecto y no tendrá validez sin sus anexos y firmas correspondientes, ni exime al Titular del cumplimiento
            de la normativa vigente, así como de los trámites, autorizaciones o requisitos que deban gestionarse ante otras instituciones competentes.
        </p>
    </div>


    <div class="section page-break">
        <h2 style="align-items: center">ANEXO</h2>
        <br>
        <h2>Detalle de Índices INA - Naturaleza de Actividad</h2>
        @foreach ($detalleIna as $item)
            <div style="margin-bottom: 12px;">
                <p><strong>Actividad:</strong> {{ $item['ACTIVIDAD'] }}</p>
                <p><strong>Grupo:</strong> {{ $item['GRUPO'] }} &nbsp; | &nbsp; <strong>Clase:</strong> {{ $item['CLASE'] }}</p>

                @if ($item['tipo'] === 'con_indices')
                    <table>
                        <thead>
                            <tr>
                                <th>Índice</th>
                                <th>Ponderación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item['indices'] as $indice)
                                <tr>
                                    <td>{{ $indice['INDICE'] }}</td>
                                    <td>{{ $indice['PONDERACION'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif ($item['tipo'] === 'valor_directo')
                    <p><em>Valor calculado directamente.</em></p>
                    <p><strong>Ponderación:</strong> {{ $item['VALOR'] }}</p>
                @endif
            </div>
            <hr>
        @endforeach
    </div>

    <div class="section page-break">
        <h2>Índice Potencial de Impacto Ambiental</h2>
        @foreach ($detallePia as $categoria => $escenarios)
            <div style="margin-bottom: 12px;">
                <p><strong>CEIA:</strong> {{ $categoria }}</p>
                <table>
                    <thead>
                        <tr>
                            <th>Escenario</th>
                            <th>Ponderación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($escenarios as $escenario)
                            <tr>
                                <td>{{ $escenario['ESCENARIO'] }}</td>
                                <td>{{ $escenario['VALOR'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
        @endforeach
    </div>

    <div class="section page-break">
        <h2>Índice de Significancia Ambiental</h2>
        <h3 style="color: #030F4F;">Conservan Atributos del Paisaje</h3>
        @forelse ($conservanIsa as $categoria => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>{{ $categoria }}</strong></p>
                <table>
                    <thead>
                        <tr>
                            <th>Subactividad</th>
                            <th>Área Polígono</th>
                            <th>% Área</th>
                            <th>Ponderación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->SUBACTIVIDAD }}</td>
                                <td>{{ $item->AREA }}</td>
                                <td>{{ $item->PORCENTAJE_AREA }}</td>
                                <td>{{ $item->VALOR }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
        @empty
            <div class="empty-message">No se aplicó este criterio.</div>
        @endforelse

        <h3 style="color: #030F4F; margin-top: 30px;">No Conservan Atributos del Paisaje</h3>
        @forelse ($noConservanIsa as $categoria => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>{{ $categoria }}</strong></p>
                <table>
                    <thead>
                        <tr>
                            <th>Área Polígono</th>
                            <th>% Área</th>
                            <th>Ponderación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item->AREA }}</td>
                                <td>{{ $item->PORCENTAJE_AREA }}</td>
                                <td>{{ $item->VALOR }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
        @empty
            <div class="empty-message">No se aplicó este criterio.</div>
        @endforelse
    </div>

        {{-- INICIO DEL BLOQUE DE COORDENADAS DINÁMICAS --}}
<div style="margin-top: 15px; margin-bottom: 15px;">
    <strong style="color: #030F4F">Ubicación Geoespacial y Vértices del Polígono:</strong>

    @php
        // 1. Limpieza y preparación de datos
        // Eliminamos paréntesis y espacios en blanco para evitar errores de array
        $cadenaLimpia = str_replace(['(', ')', ' '], '', $datosGenerales->PROY_UBICACION);
        $arrayDatos = explode(',', $cadenaLimpia);
        
        // Calcular cuántos pares de coordenadas existen
        $totalComponentes = count($arrayDatos);
        $totalVertices = floor($totalComponentes / 2); 
        
        // DEFINICIÓN DEL LÍMITE (THRESHOLD)
        // Si tiene 20 vértices o menos, los mostramos todos. Si tiene más, resumimos.
        $limiteVisualizacion = 20; 
        $esListaCompleta = ($totalVertices <= $limiteVisualizacion);
    @endphp

    <table style="width: 100%; border-collapse: collapse; font-size: 10px; margin-top: 5px;">
        <thead style="background-color: #f4f4f4; color: #030F4F;">
            <tr>
                <th style="border: 1px solid #ddd; padding: 4px; width: 40%;">Descripción / Punto</th>
                <th style="border: 1px solid #ddd; padding: 4px;">Latitud</th>
                <th style="border: 1px solid #ddd; padding: 4px;">Longitud</th>
            </tr>
        </thead>
        <tbody>
            @if($esListaCompleta)
                {{-- CASO 1: POCOS VÉRTICES (Casa, Terreno) - MOSTRAR TODOS --}}
                @for ($i = 0; $i < $totalVertices; $i++)
                    @php
                        $posLat = $i * 2;
                        $posLon = $posLat + 1;
                        $lat = $arrayDatos[$posLat] ?? '-';
                        $lon = $arrayDatos[$posLon] ?? '-';
                        
                        // Determinamos etiqueta
                        $etiqueta = "Vértice " . ($i + 1);
                        if($i == 0) $etiqueta .= " (Inicio)";
                        if($i == $totalVertices - 1) $etiqueta .= " (Cierre)";
                    @endphp
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 4px;">{{ $etiqueta }}</td>
                        <td style="border: 1px solid #ddd; padding: 4px;">{{ trim($lat) }}</td>
                        <td style="border: 1px solid #ddd; padding: 4px;">{{ trim($lon) }}</td>
                    </tr>
                @endfor
            @else
                {{-- CASO 2: MUCHOS VÉRTICES (Carretera) - MOSTRAR MUESTRA ESTRATÉGICA --}}
                @php
                    $indices = [
                        0,                              // Inicio
                        floor($totalVertices * 0.25),   // 25%
                        floor($totalVertices * 0.50),   // Mitad
                        floor($totalVertices * 0.75),   // 75%
                        $totalVertices - 1              // Final
                    ];
                    $etiquetas = [
                        "Vértice Inicial (Punto 0)",
                        "Referencia al 25% del trazo",
                        "Referencia al 50% (Punto Medio)",
                        "Referencia al 75% del trazo",
                        "Vértice de Cierre (Polígono Cerrado)"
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
                        <td style="border: 1px solid #ddd; padding: 4px;"><strong>{{ $etiquetas[$k] }}</strong></td>
                        <td style="border: 1px solid #ddd; padding: 4px;">{{ trim($lat) }}</td>
                        <td style="border: 1px solid #ddd; padding: 4px;">{{ trim($lon) }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    {{-- NOTA LEGAL DINÁMICA --}}
    <p style="font-size: 9px; color: #555; text-align: justify; margin-top: 5px; border-top: 1px solid #eee; padding-top: 5px;">
        <strong>Nota Técnica:</strong> 
        El polígono del proyecto está constituido por un total de <strong>{{ number_format($totalVertices) }} vértices</strong>.
        
        @if(!$esListaCompleta)
            {{-- Texto para Carreteras/Polígonos Grandes --}}
            Debido a la alta complejidad y extensión del trazo (ej. infraestructura lineal o polígonos complejos), 
            la tabla anterior presenta una <strong>muestra representativa y equidistante</strong> para identificación legal. 
            La geometría completa se encuentra resguardada digitalmente en el expediente del Sistema de Evaluación Ambiental (SEA).
        @else
            {{-- Texto para Casas/Terrenos Simples --}}
            Se detalla la totalidad de los vértices que componen el área del proyecto declarado.
        @endif
    </p>
</div>
{{-- FIN DEL BLOQUE --}}



    <div class="section page-break">
        <h2>Documentos técnicos Requeridos</h2>
        @forelse ($documentosTecnicos as $aspecto => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>Aspecto:</strong> {{ $aspecto }}</p>
                <table>
                    <thead>
                        <tr>
                            <!--th>Código</th-->
                            <th>Nombre del Documento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item)
                            <tr>
                                <!--td>{{ $item->CODIGO }}</td-->
                                <td>{{ $item->NOMBRE_DOCUMENTO }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <hr>
        @empty
            <div class="empty-message">No se encontraron documentos para este proyecto.</div>
        @endforelse

        <h2>Requisitos legales y factibilidades </h2>
        @forelse ($requisitosLegalesFactibilidades as $requisito => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>Requisito:</strong> {{ $requisito }}</p>
            </div>
            <hr>
        @empty
            <div class="empty-message">No se encontraron documentos para este proyecto.</div>
        @endforelse
        <br>

        <h2>Estudio de impacto ambiental</h2>
        @forelse ($estudioImpactoAmbiental as $impacto => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>Requisito:</strong> {{ $impacto }}</p>
                <p><strong>Termino de referencia:</strong></p><a href="https://appsdec.ambiente.gob.sv/docs/T%C3%89RMINOS%20DE%20REFERENCIA%20GENERALES_APROBADOS.pdf">Descargue en el siguiente enlace</a>
                <p>Completar atendiendo los formatos mostrados en el ANEXO 3, disponibles en: </p><a href="https://appsdec.ambiente.gob.sv/docs/GU%C3%8DA%20T%C3%89CNICA%20PARA%20EL%20AN%C3%81LISIS%20Y%20EVALUACI%C3%93N%20AMBIENTAL%20APROBADA%20.pdf">Guía Técnica para la Elaboración del Programa de Manejo Ambiental (PMA) y Planes de Gestión Ambiental (PGA)</a>
            </div>
            <hr>
        @empty
            <div class="empty-message">No se encontraron documentos para este proyecto.</div>
        @endforelse
    </div>

    </div>

    <div class="section page-break">
        <h2>Áreas ISA Interceptadas por Polígono</h2>

        @if(!empty($categoriasIsa))
            @foreach($categoriasIsa as $elemento)
                <div style="margin-bottom: 20px;">
                    <p><strong>Categoría:</strong> {{ $elemento['categoria'] }}</p>
                    <p><strong>Porcentaje:</strong> {{ $elemento['porcentaje'] }}%</p>
                </div>
                <hr>
            @endforeach
        @else
            <p style="background-color: #f0f0f0; padding: 8px;">No se han interceptado áreas ISA por polígono.</p>
        @endif
    </div>
</body>
</html>
