@if (count($documentosAFirmarListAll) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($documentosAFirmarListAll as $documentosAFirmar)
        <tr>
            <td>
                <h4 class="font-weight-bold my-0 py-0"> {{ $documentosAFirmar->NOMBRE_DOCUMENTO}} </h4>
            </td>


            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentosAFirmar->TIPO_DOCUMENTO}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentosAFirmar->USUA_NOMBRE}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentosAFirmar->COMENTARIOS}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">
                <h4 class="font-weight-bold my-0 py-0"> {{$documentosAFirmar->FECHA_ASIGNACION}} </h4>
            </td>

            <td class="text-wrap" style="width: 500px;">

                @php
                  $fechaActual = new DateTime();
                  $fechaProporcionada = new DateTime($documentosAFirmar->FECHA_ASIGNACION);
                  $diferencia = $fechaActual->diff($fechaProporcionada);
                  $anios = $diferencia->y;
                  $meses = $diferencia->m;
                  $dias = $diferencia->d;
                  $horas = $diferencia->h;
                  $minutos = $diferencia->i;
                  $segundos = $diferencia->s;
                  $tiempoTranscurrido = '';

                    if ($anios > 0) {
                        $tiempoTranscurrido = "$anios años";
                    } elseif ($meses > 0) {
                        $tiempoTranscurrido = "$meses meses";
                    } elseif ($dias > 0) {
                        $tiempoTranscurrido = "$dias días";
                    } elseif ($horas > 0) {
                        $tiempoTranscurrido = "$horas horas";
                    } elseif ($minutos > 0) {
                        $tiempoTranscurrido = "$minutos minutos";
                    } else {
                        $tiempoTranscurrido =  "$segundos segundos";
                    }


                @endphp
                <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info">Lo tienes hace {{$tiempoTranscurrido}} </span></h4>
            </td>

            <td>

                <a href='{{$documentosAFirmar->DOCUMENTO_URL}}' target="_blank" class="btn colorSea text-white">
                    <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;
                </a>

                <a hidden href="{{ route('google.firmarDocFec', [$documentosAFirmar->ID_SOLICITUD_FIRMA, $documentosAFirmar->ID_ASIGNACION]) }}" class="btn colorSea text-white" >Firmar</a>
                <button hidden onclick="MakeRequestData('{{route('google.rechazoFirmaModal',['asignacion'=> $documentosAFirmar->ID_ASIGNACION])}}', '#modal-content', true, '#modal-used')" class="btn btn-danger text-white" ><i class="fa fa-thumbs-down" aria-hidden="true"></i></button>
            </td>
        </tr>

    @endforeach
    @if (count($documentosAFirmarListAll) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $documentosAFirmarListAll])
