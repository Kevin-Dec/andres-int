@if (count($data_req) > 0)
    @php
        $N_Dat = '--';
        $i = 1;
    @endphp
    @foreach ($data_req as $dat)
    <tr>
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ $i }} </h5>
        </td>
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ $dat->TITU_NOMBRE_CORTO ?? $N_Dat}}<br>{{ $dat->TIPT_NOMBRE ?? $N_Dat }} </h5>
        </td>
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ $dat->TITU_NIT ?? $N_Dat }} </h5>
        </td>   
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ $dat->TITU_DIRECCION }}<br>{{ $dat->MUNI_NOMBRE.','.$dat->DEPA_NOMBRE ?? $N_Dat }} </h5>
        </td>
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ $dat->TITD_TELEFONO}}  </h5>
        </td>
        <td>
            <h5 class="font-weight-bold my-0 py-0"> {{ date('d/m/Y', strtotime($dat->FECHA_CREACION)) }}<br>{{ $dat->TITD_NOMBRE.' '.$dat->TITD_APELLIDO }}</h5>
        </td>
        <td>
            <h5 class="font-weight-bold my-0 py-0">{{ $dat->TITE_NOMBRE ?? $N_Dat }}</h5>
        </td>
    </tr>
    @php
        $i++;
    @endphp
    @endforeach
@else
<tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@endif