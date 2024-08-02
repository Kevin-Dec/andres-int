@if (count($historialAprobaciones) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($historialAprobaciones as $aprobacion)
    <tr>
        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $aprobacion->TIPO }} </h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $aprobacion->USUA_SOL}} </h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $aprobacion->USUA_ASIG}} </h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($aprobacion->FECHA_SOLICITUD)->format('d/m/Y') }}</h4>
        </td>

         <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($aprobacion->FECHA_REVISION)->format('d/m/Y') }}</h4>
        </td>


        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$aprobacion->COMENTARIOS_SOLICITUD}}</h4>
        </td>


        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$aprobacion->RESPUESTA}}</h4>
        </td>


            @switch($aprobacion->ID_ESTADO_APROBACION)

               @case(2)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-success">{{$aprobacion->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(3)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-danger">{{$aprobacion->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(4)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-warning">{{$aprobacion->ESTADO}}</span> </h4>
                    </td>
                @break

            @endswitch
    </tr>
    @endforeach
@endif


