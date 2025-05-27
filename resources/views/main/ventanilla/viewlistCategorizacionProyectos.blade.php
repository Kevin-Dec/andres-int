
@foreach($proyectos as $Proyecto)


    <tr id="ProyectoCat-Item{{$Proyecto->PROY_ID}}">

            <td class="text-wrap" style="width: 500px;">
                @if ($Proyecto->TITU_ID == 93 || $Proyecto->ESTP_ID == 7)
                    PROY-{{$Proyecto->PROY_ID}}
                @else
                    <span class="badge heartBeat" style="background-color: #030F4F; font-size:15px"><strong>{{$Proyecto->PROY_INICIALIDENTIFICADOR}}{{$Proyecto->PROY_IDENTIFICADOR}}-{{$Proyecto->PROY_ANIOIDENTIFICADOR}}</strong></span>
                @endif

            </td>

            <td class="text-wrap" style="width: 500px;">{{$Proyecto->PROY_NOMBRE}}</td>

            @if ($Proyecto->TITU_ID==93)
                <td class="text-wrap" style="width: 500px;"><span class="badge bg-pill bg-warning" style="font-size: 15px">Sin asignar</span></td>
            @else
                <td class="text-wrap" style="width: 500px;">{{$Proyecto->TITU_NOMBRE}}</td>
            @endif

            <td>$ {{$Proyecto->PROY_MONTO}}</td>
            <td class="text-wrap" style="width: 500px;">{{$Proyecto->MUNI_NOMBRE}}</td>

            <td class="text-wrap" style="width: 500px;">
                @php
                    $colores = [
                        2 => 'bg-gray-custom', //Esperando ingreso de documentación técnica y legal
                        3 => 'bg-primary', // Documentos en verificación
                        1 => 'bg-info', // En evaluación
                        4 => 'bg-warning', // Llenando formulario ambiental
                        5 => 'bg-success', // Proceso finalizado
                        6 => 'bg-secondary',
                        7 => 'bg-secondary', // categorizacion N1
                    ];
                @endphp


                @if(array_key_exists($Proyecto->ESTP_ID, $colores))
                    <span class="badge {{ $colores[$Proyecto->ESTP_ID] }}">
                        {{ $Proyecto->ESTP_NOMBRE }}
                    </span>
                @else
                    {{ $Proyecto->ESTP_NOMBRE }}
                @endif
            </td>
            <td>
                @if ($Proyecto->DOT == 1)
                    <span class="badge bg-dark">
                        DOT
                    </span>
                @else
                    <span class="badge bg-info">
                        SEA
                    </span>
                @endif
            </td>

            <td>
                @if ($Proyecto->NIVEL == 1)
                    <strong>N1</strong>
                @elseif ($Proyecto->NIVEL == 7)
                    <strong>N2</strong>
                @elseif ($Proyecto->NIVEL == 3)
                    <strong>N3</strong>
                @endif
            </td>

            <td>
                {{ $Proyecto->PROY_FCREACION }}
            </td>

            <td>
                <div class="justify-content-end m-2">
                    <a class="btn btn-primary" href="{{route('rai.resultado', [$Proyecto->PROY_ID])}}" title="Ver Detalle">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </td>
    </tr>

    <style>

    .bg-gray-custom {
        background-color: #030F4F;
        color: white;
    }

    </style>
@endforeach

@include('helpers.paginador', ['Datos' => $proyectos, 'cols' => 6])
