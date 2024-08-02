@if (count($data_req) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->NOMBRE_TITULAR }} </h4>
        </td>
        <td class="text-wrap" style="width: 600px;">
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0"></span> {{ $dat->NOMBRE_PLANTA }} </h4>

        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->TIPO_PLANTA}} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->DIRECCION }} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->IDENTIFICADOR}} </h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($dat->FECHA_MUESTREO)->format('d/m/Y') }}</h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->NOMBRE_REPORTA}}<br>{{$dat->APELLIDO_REPORTA}}</h4>
        </td>


        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->EMAIL_REPORTA}} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->TELEFONO_REPORTA}} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->OBSERVACIONES}} </h4>
        </td>

        <td>
            <a  href="{{route('documento-resultado',[$dat->ID_REPORTE])}}" target="_blank" type="button" class="btn colorSea text-white">
                <i class="fas fa-file-pdf"></i>
            </a>
        </td>
    </tr>
    @endforeach
    @if (count($data_req) > 0)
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


@include('helpers.paginador', ['cols' => 10, 'Datos' => $data_req])
