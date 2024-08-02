@if (count($documentosFinalizados) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($documentosFinalizados as $documentoFinalizado)
        <tr>
            <td>
                <h4 class="font-weight-bold my-0 py-0"> {{ $documentoFinalizado->NOMBRE_DOCUMENTO}} </h4>
            </td>


            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->TIPO_DOCUMENTO}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->COMENTARIOS}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->FECHA_CREACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->USUA_NOMBRE}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->COMENTARIO_FINALIZACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoFinalizado->FECHA_FINALIZACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                @if ($documentoFinalizado->PROCESO_FINALIZADO == 1)
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-success">Finalizado</span></h4>
                @else
                     <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-warning">Observado</span></h4>
                @endif

            </td>

            <td>

                <a href='{{$documentoFinalizado->DOCUMENTO_URL}}' target="_blank" class="btn colorSea text-white" >
                    <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;
                </a>

                <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.asignacionesFirmaFec', ['solicitudFirmaId' =>  $documentoFinalizado->ID_SOLICITUD_FIRMA ])}}', '#bigmodal-content', true, '#bigmodal-used')">Firmantes</button>

            </td>
        </tr>

    @endforeach
    @if (count($documentosFinalizados) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $documentosFinalizados])



