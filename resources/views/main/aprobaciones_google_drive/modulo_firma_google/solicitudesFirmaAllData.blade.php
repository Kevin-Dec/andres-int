@if (count($solicitudesFirmaAll) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($solicitudesFirmaAll as $solicitudesFirmaAllItem)
        <tr>
            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{ $solicitudesFirmaAllItem->ID_SOLICITUD_FIRMA }} </h4>
            </td>

            <td>
                <h4 class="font-weight-bold my-0 py-0"> {{ $solicitudesFirmaAllItem->NOMBRE_DOCUMENTO}} </h4>
            </td>


            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->TIPO_DOCUMENTO}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->COMENTARIOS}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->FECHA_CREACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->USUARIO_CREO}} </h4>
            </td>


            @if($solicitudesFirmaAllItem->FIRMANTES_COMPLETADOS == 0 && $solicitudesFirmaAllItem->TOTAL_FIRMANTES == 0)

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-secondary">Sin asignación</span></h4>
                </td>

            @elseif ($solicitudesFirmaAllItem->SOLICITUD_COMPLETADA == 1 )

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-success">{{ $solicitudesFirmaAllItem->FIRMANTES_COMPLETADOS }} de {{ $solicitudesFirmaAllItem->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>

            @elseif ($solicitudesFirmaAllItem->SOLICITUD_COMPLETADA == 0)
                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-warning textWhite">{{ $solicitudesFirmaAllItem->FIRMANTES_COMPLETADOS }} de {{ $solicitudesFirmaAllItem->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>
            @else

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-danger textWhite">{{ $solicitudesFirmaAllItem->FIRMANTES_COMPLETADOS }} de {{ $solicitudesFirmaAllItem->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>


            @endif


            <td class="text-wrap" style="width: 500px; background-color: #eeeeee">
                @if ($solicitudesFirmaAllItem->COMENTARIO_FINALIZACION == null)
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary">Sin revisión</span></h4>
                @else
                    <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->COMENTARIO_FINALIZACION}} </h4>
                @endif

            </td>

            <td class="text-wrap" style="width: 500px; background-color: #eeeeee">
                @if ($solicitudesFirmaAllItem->FECHA_FINALIZACION == null)
                   <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary">Sin revisión</span></h4>
                @else
                   <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->FECHA_FINALIZACION}} </h4>
                @endif

            </td>

            <td class="text-wrap" style="width: 500px; background-color: #eeeeee">

                @if($solicitudesFirmaAllItem->PROCESO_FINALIZADO == '1')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-success">Finalizado</span></h4>
                @elseif($solicitudesFirmaAllItem->PROCESO_FINALIZADO == '0')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-warning">Observado</span></h4>
                @elseif ($solicitudesFirmaAllItem->PROCESO_FINALIZADO == '2')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-danger textWhite">Abortado</span></h4>
                @else
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary">Sin revisión</span></h4>
                @endif

            </td>

            <td class="text-wrap" style="width: 500px;background-color: #eeeeee">

                @if($solicitudesFirmaAllItem->USUARIO_VERIFICO == null)
                    <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary">Sin revisión</span></h4>
                @else
                    <h4 class="font-weight-bold my-0 py-0"> {{$solicitudesFirmaAllItem->USUARIO_VERIFICO}} </h4>
                @endif
            </td>

            <td>

                <a href='{{$solicitudesFirmaAllItem->DOCUMENTO_URL}}' target="_blank" class="btn colorSea text-white" >
                    <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;
                </a>

                <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.asignacionesFirmaFec', ['solicitudFirmaId' =>  $solicitudesFirmaAllItem->ID_SOLICITUD_FIRMA ])}}', '#bigmodal-content', true, '#bigmodal-used')">Firmantes</button>

            </td>
        </tr>

    @endforeach

    @if (count($solicitudesFirmaAll) > 0)
    <tr><td colspan="10" class="pb-2 pt-2">
        <div class="d-flex justify-content-center">
            <nav aria-label="Page navigation example">
                <ul class="pagination">

                </ul>
            </nav>
        </div>
    </td></tr>
    @endif
@endif


@include('helpers.paginador', ['cols' => 10, 'Datos' => $solicitudesFirmaAll])



