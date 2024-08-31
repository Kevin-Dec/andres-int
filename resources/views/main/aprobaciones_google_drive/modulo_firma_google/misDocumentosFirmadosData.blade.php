@if (count($misDocumentosFirmados) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($misDocumentosFirmados as $misFirmados)
        <tr>
            <td>
                <h4 class="font-weight-bold my-0 py-0"> {{ $misFirmados->NOMBRE_DOCUMENTO}} </h4>
            </td>


            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$misFirmados->TIPO_DOCUMENTO}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$misFirmados->FECHA_ASIGNACION}} </h4>
            </td>
            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$misFirmados->FECHA_COMPLETADO}} </h4>
            </td>

            @if($misFirmados->FIRMANTES_COMPLETADOS == 0 && $misFirmados->TOTAL_FIRMANTES == 0)

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-secondary">Sin asignación</span></h4>
                </td>

            @elseif ($misFirmados->SOLICITUD_COMPLETADA == 1 )

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-success">{{ $misFirmados->FIRMANTES_COMPLETADOS }} de {{ $misFirmados->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>

            @elseif ($misFirmados->SOLICITUD_COMPLETADA == 0)
                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-warning textWhite">{{ $misFirmados->FIRMANTES_COMPLETADOS }} de {{ $misFirmados->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>
            @else

                <td class="text-wrap" style="width: 500px;">
                    <h4 class="font-weight-bold my-0 py-0"> <span class="badge bg-danger textWhite">{{ $misFirmados->FIRMANTES_COMPLETADOS }} de {{ $misFirmados->TOTAL_FIRMANTES }} firmantes</span></h4>
                </td>

            @endif

            <td class="text-wrap" style="width: 500px;">

                @if($misFirmados->PROCESO_FINALIZADO == '1')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-success">Finalizado</span></h4>
                @elseif($misFirmados->PROCESO_FINALIZADO == '0')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-warning">Observado</span></h4>
                @elseif ($misFirmados->PROCESO_FINALIZADO == '2')
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-danger textWhite">Abortado</span></h4>
                @else
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary">Sin revisión</span></h4>
                @endif

            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$misFirmados->COMENTARIO_FINALIZACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$misFirmados->FECHA_FINALIZACION}} </h4>
            </td>

            <td>

                <a href='{{$misFirmados->DOCUMENTO_URL}}' target="_blank" class="btn colorSea text-white" >
                    <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;
                </a>

                <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.asignacionesFirmaFec', ['solicitudFirmaId' =>  $misFirmados->ID_SOLICITUD_FIRMA ])}}', '#bigmodal-content', true, '#bigmodal-used')">Firmantes</button>
            </td>
        </tr>

    @endforeach
    @if (count($misDocumentosFirmados) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $misDocumentosFirmados])



