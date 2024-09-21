@if (count($asignaciones) == 0)
    <tr id="sinDatos"><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($asignaciones as $asignacion)
        <tr>
            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0">{{ $asignacion->USUA_NOMBRE }}</h4>
            </td>

            <td>
                <h4 class="font-weight-bold my-0 py-0">{{ $asignacion->ORDEN_FIRMA }}</h4>
            </td>

            @if($asignacion->COMPLETADO==0)

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info text-white">Pendiente</span></h4>
                </td>

            @else

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-success">Completado</span></h4>
                </td>

            @endif

            <td>
                <h4 class="font-weight-bold my-0 py-0">{{ $asignacion->COMENTARIO_FIRMA }}</h4>
            </td>

            @if($asignacion->TIPO_FIRMA==1)

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-primary" >Certificada</span></h4>
                </td>

            @else

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-light" style="color: black;border : 1px solid gray">Simple</span></h4>
                </td>

            @endif



            <td>
                <h4 class="font-weight-bold my-0 py-0">{{ $asignacion->FECHA_ASIGNACION }}</h4>
            </td>

            <td>
                <h4 class="font-weight-bold my-0 py-0">{{ $asignacion->FECHA_COMPLETADO }}</h4>
            </td>

            <td>
                @if ($completado == 0)

                    <a href='#' onclick="" class="btn colorSea text-white" >
                        </i>&nbsp;Quitar
                    </a>

                @endif
            </td>
        </tr>
    @endforeach
@endif
