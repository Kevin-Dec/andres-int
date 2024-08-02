@if (count($aprobaciones) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($aprobaciones as $aprobacion)
    <tr>
        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $aprobacion->TIPO }} </h4>
        </td>
        <td class="text-wrap" style="width: 600px;">
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0"></span> {{ $aprobacion->NAME }} </h4>

        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $aprobacion->USUA_NOMBRE}} </h4>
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
                @case(1)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info">{{$aprobacion->ESTADO}}</span> </h4>
                    </td>
                @break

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

        <td>
            @if ($aprobacion->ID_ESTADO_APROBACION == 1)
                <a href='#' onclick="openModal('{{ route('aprobacion.modal',$aprobacion->ID_APROBACION)}}','GET')" class="btn btn-outline-warning" >
                    <i class="fas fa-edit"></i>
                </a>
            @endif

            <a href='#' onclick="openModalVarios('{{ route('historial_aprobaciones.recurso',$aprobacion->ID_RECURSO)}}','GET')" class="btn btn-outline-info" >
                <i class="fa fa-history" aria-hidden="true"></i>&nbsp;Historial
            </a>

            <a href='#' onclick="editarDocuDriveRecurso({{ $aprobacion->ID_RECURSO }})" class="btn btn-outline-secondary" >
                <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;Ver
            </a>
        </td>
    </tr>
    @endforeach
    @if (count($aprobaciones) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $aprobaciones])


<script>

    function editarDocuDriveRecurso(recurso) {
                LoadingAlert();

                $.ajax({
                    type: "GET",
                    url: '{{ route("editar.recurso-aprobacion")}}' + '/' + recurso,
                    success: function (data) {

                        window.open(data, "_blank");
                        window.focus();

                        Alerts.close();
                    },
                    error: function (error) {
                        alert("Error en la consulta");

                    },
                });

    }


</script>




