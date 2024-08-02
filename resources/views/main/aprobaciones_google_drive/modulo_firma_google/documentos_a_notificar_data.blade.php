@if (count($documentosNotificar) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($documentosNotificar as $documentoNotificar)
        <tr>
            <td>
                <h4 class="font-weight-bold my-0 py-0"> {{ $documentoNotificar->NOMBRE_DOCUMENTO}} </h4>
            </td>


            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoNotificar->TIPO_DOCUMENTO}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoNotificar->COMENTARIOS}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoNotificar->FECHA_CREACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentoNotificar->USUA_NOMBRE}} </h4>
            </td>

            <td>

                <a href='{{$documentoNotificar->DOCUMENTO_URL}}' target="_blank" class="btn colorSea text-white" >
                    <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;
                </a>

                <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.asignacionesFirmaFec', ['solicitudFirmaId' =>  $documentoNotificar->ID_SOLICITUD_FIRMA ])}}', '#bigmodal-content', true, '#bigmodal-used')">Firmantes</button>

                <button onclick="MakeRequestData('{{route('google.documentosNotiAprobaRechazo-modal',['solicitudFirmaId'=> $documentoNotificar->ID_SOLICITUD_FIRMA,'tipoRechazoAprob'=> 1])}}', '#modal-content', true, '#modal-used')" class="btn btn-success text-white" ><i class="fa fa-thumbs-up" aria-hidden="true"></i></button>
                <button onclick="MakeRequestData('{{route('google.documentosNotiAprobaRechazo-modal',['solicitudFirmaId'=> $documentoNotificar->ID_SOLICITUD_FIRMA,'tipoRechazoAprob'=> 2])}}', '#modal-content', true, '#modal-used')" class="btn btn-danger text-white" ><i class="fa fa-thumbs-down" aria-hidden="true"></i></button>
            </td>
        </tr>

    @endforeach
    @if (count($documentosNotificar) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $documentosNotificar])



