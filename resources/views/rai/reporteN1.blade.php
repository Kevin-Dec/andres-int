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
            margin: 5px 0;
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


        .etapas-container {
    display: flex;
    align-items: center;
    gap: 20px; /* espacio entre etiqueta y checkboxes */
    flex-wrap: nowrap;
}

.etapas-label {
    font-weight: bold;
    color: #030F4F;
    white-space: nowrap;
}

.etapas-checkboxes {
    display: flex;
    gap: 12px; /* espacio entre cada checkbox */
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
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
                        TRÁMITE FINALIZADO-NO REQUIERE DOCUMENTACIÓN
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
        <p><strong style="color: #030F4F">CATN1-{{$datosGenerales->PROY_IDENTIFICADOR}}-{{$datosGenerales->PROY_INICIALIDENTIFICADOR}}{{$datosGenerales->PROY_IDENTIFICADOR}}-{{$datosGenerales->PROY_ANIOIDENTIFICADOR}}</strong></p>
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
        <p>Con base en la información proporcionada a través del Formulario Ambiental, se le
            comunica que su proyecto no genera impactos ambientales significativos sobre los
            aspectos ambientales informados en el reporte anexo; por lo que ha sido categorizado
            como <strong>Nivel 1 (N1), Proyectos con Impacto Ambiental Potencial Bajo (PIAB)</strong>, atendiendo la Categorización
            Ambiental de Proyectos 2025. En consecuencia, no se requiere la presentación de documentación ni la realización
            de trámites adicionales en este Ministerio.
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
        </div><br>

        <p style="text-align: right;">Atentamente,</p>
        <br><br>
        <p style="text-align: right;">
            Arq. Carlos Andrés Shonenberg Llach<br>
            Director General de Evaluación y Cumplimiento Ambiental<br>
            Ministerio de Medio Ambiente y Recursos Naturales
        </p>

        <h4>Nota:</h4>
        <p style="font-size: 11px;">
            Esta nota es válida únicamente mientras no se modifiquen los componentes, aspectos ambientales o las actividades declaradas en el Formulario Ambiental. En caso de detectarse omisiones o cambios, el Titular deberá completar nuevamente dicho Formulario e iniciar un nuevo procedimiento conforme a los ajustes requeridos.
            <strong style="color: red">La presente no tendrá validez sin sus anexos y firmas correspondientes, ni exime al Titular del cumplimiento de la normativa ambiental vigente, así como de los trámites, autorizaciones o requisitos que deban gestionarse ante otras instituciones competentes.</strong>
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

    <p><strong style="color: #030F4F">Coordenadas:</strong> {{ $datosGenerales->PROY_UBICACION }}</p>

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






