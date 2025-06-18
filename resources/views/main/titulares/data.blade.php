@if (count($data_req) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @php
        $N_Dat = '--';
    @endphp
    @foreach ($data_req as $dat)
    <tr>
        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->TITU_NOMBRE }} </h4>
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">DUI:</span> {{ $dat->TITU_DUI ?? $N_Dat }} </h4>
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">NIT:</span> {{ $dat->TITU_NIT ?? $N_Dat }} </h4>
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">TIPO:</span> {{ $dat->TIPT_NOMBRE ?? $N_Dat }}</h4>
        </td>
        <td class="text-wrap" style="width: 600px;">
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">DEPARTAMENTO: </span> {{ $dat->DEPA_NOMBRE ?? $N_Dat }} </h4>
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">MUNICIPIO: </span> {{ $dat->MUNI_NOMBRE ?? $N_Dat }} </h4>
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0">DIRECCIÓN: </span> {{ $dat->TITU_DIRECCION ?? $N_Dat }} </h4>
        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->USUA_LOGIN ?? $N_Dat }} </h4>
        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->USUA_ASIGNACION ?? $N_Dat }} </h4>
        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($dat->FECHA_CREACION)->format('d/m/Y h:i a') }}</h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> @if ($dat->FECHA_UPDATE == Null)
                {{ \Carbon\Carbon::parse($dat->FECHA_CREACION)->format('d/m/Y h:i a') }}
            @else
                {{ \Carbon\Carbon::parse($dat->FECHA_UPDATE)->format('d/m/Y h:i a') }}
            @endif</h4>
        </td>

        <td>
            <h3><span class="badge bg-{{ $dat->TITE_ESTILO }}">{{ $dat->TITE_NOMBRE ?? $N_Dat}}</span></h3>
        </td>
        <td>
            @if($dat->TITU_REGISTRO_DOT != null)
                <h3><span class="badge bg-secondary">DOT</h3>
            @elseif ($dat->TITU_ITEM_VUC != null)
                <h3><span class="badge bg-secondary">DTC</h3>    
            @else
                <h3><span class="badge bg-info">SISTEMA</h3>
            @endif

        </td>
        <td>
            <form action="{{route('titulares.detalle', $dat->TITU_ID)}}" class="detalle d-inline" method="POST">
                @csrf @method('put')
                <button type="submit" class="btn" data-toggle='tooltip' title="Detalle de titular">
                    <i class="text-info fas fa-eye"></i>
                </button>
            </form>
            @if ($user == 9661 || $user == 9662 || $user == 7019 || $user == 9289 || $user == 7211 || $user == 55 || $user == 14539)
                @if ($dat->TITE_ID==2)
                    <button class="btn btn-outline-warning" data-toggle='tooltip' title="Vincular usuario"
                    onclick="MakeRequestData('{{ route('titulares.vincular') }}', '#modal-content', true,
                    '#modal-used', 'POST', 2, '', false, false, ['Id/{{$dat->TITU_ID}}', 'Total/0', 'Accion/3', 'Contenedor/#titularList{{$dat->TITU_ID}}'])">
                        <i class="fas fa-edit"></i>
                    </button>
                @endif
            @endif
        </td>
    </tr>
    @endforeach
    @if (count($data_req) > 0)
    <tr><td colspan="5" class="pb-2 pt-2">
        <div class="d-flex justify-content-center">
            <nav aria-label="Page navigation example">
                <ul class="pagination">

                </ul>
            </nav>
        </div>
    </td></tr>
    @endif
@endif


@include('helpers.paginador', ['cols' => 6, 'Datos' => $data_req])
