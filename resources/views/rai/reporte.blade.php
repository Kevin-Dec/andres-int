<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte del Proyecto</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 15px;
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
            padding-top: 100px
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

    </style>
</head>
<body>


    <div class="header visible">
        <table  width="100%">
            <tr>
                <td style="width: 30%">
                    <img src="https://storage.googleapis.com/documentos-varios/LOGOS/logo_marn.png" class="logo" alt="Logo Institucional">
                </td>
                <td style="width: 70%">
                    <h4 style="color: #030F4F">REPORTE DEL PROYECTO</h4> Fecha Emisión: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
                </td>
            </tr>
        </table>
    </div> 
    
    
    @if ($datosGenerales->TITU_ID == 93)
        <div class="watermark">NO OFICIAL</div>    
    @endif
    
    

    <!-- Contenido del reporte -->
    <div class="section-generales">
        <h2>Datos Generales del Proyecto</h2>
        <p><strong style="color: #030F4F">Nombre:</strong> {{ $datosGenerales->PROY_NOMBRE }}</p>
        <p><strong style="color: #030F4F">Descripción:</strong> {{ $datosGenerales->PROY_DESCRIPCION }}</p>
        <p><strong style="color: #030F4F">Coordenadas:</strong> {{ $datosGenerales->PROY_UBICACION }}</p>
        <p><strong style="color: #030F4F">Dirección:</strong> {{ $datosGenerales->PROY_DIRECCION }}</p>
        <p><strong style="color: #030F4F">Municipio:</strong> {{ $municipio->MUNI_NOMBRE ?? '' }}</p>
        <p><strong style="color: #030F4F">Departamento:</strong> {{ $departamento->DEPA_NOMBRE ?? '' }}</p>
        <p><strong style="color: #030F4F">Monto:</strong> ${{ number_format($datosGenerales->PROY_MONTO, 2) }}</p>
    </div>
    
    <div class="section">   
        <h2 style="color: #030F4F">Resultados obtenidos </h2>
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
    </div>

    
    <div class="section page-break">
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

    <div class="section page-break">
        <h2>Documentos Requeridos</h2>
        @forelse ($documentosTecnicos as $aspecto => $items)
            <div style="margin-bottom: 12px;">
                <p><strong>Aspecto:</strong> {{ $aspecto }}</p>
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre del Documento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item)
                            <tr>
                                <td>{{ $item->CODIGO }}</td>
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
    </div>


    <div class="section">
        <h2>Actividades seleccionadas</h2>
    
        @if($subActividadesGuardadas->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left;">Subactividad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subActividadesGuardadas as $elemento)
                        <tr>
                            <td>{{ $elemento->SUBACTIVIDAD }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="background-color: #f0f0f0; padding: 8px;">No se han registrado subactividades.</p>
        @endif
    </div>

    <div class="section">
        <h2>Clases INA </h2>
    
        @if($actividadesInaSeleccionadas->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left;">Actividad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($actividadesInaSeleccionadas as $elemento)
                        <tr>
                            <td>{{ $elemento->ACTIVIDAD }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="background-color: #f0f0f0; padding: 8px;">No se han seleccionado clases INA.</p>
        @endif
    </div>

    <div class="section">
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
