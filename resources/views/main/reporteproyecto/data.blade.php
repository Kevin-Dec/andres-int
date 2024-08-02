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
                <h5 class="font-weight-bold my-0 py-0"> {{ $dat->PROY_IDENTIFICADOR.'-'.$dat->PROY_ANIOIDENTIFICADOR.' '.$dat->PROY_NOMBRE ?? $N_Dat }} </h5>
            </td>
            <td>
                <h5 class="font-weight-bold my-0 py-0"> {{ date('d/m/Y', strtotime($dat->PROY_FCREACION)) }}<br>{{ $dat->TITU_NOMBRE ?? $N_Dat }} </h5>
            </td>   
            <td>
                <h5 class="font-weight-bold my-0 py-0"> {{ $dat->PROY_MONTO ?? $N_Dat }} </h5>
            </td>
            <td>
                <h5 class="font-weight-bold my-0 py-0"> {{ $dat->SECT_NOMBRE ?? $N_Dat }}  </h5>
            </td>
            <td>
                <h5 class="font-weight-bold my-0 py-0"> {{ $dat->CATE_NOMBRE ?? $N_Dat }}</h5>
            </td>
            <td>
                <h5 class="font-weight-bold my-0 py-0">{{ $dat->ESTP_NOMBRE ?? $N_Dat }}</h5>
            </td>
        </tr>
        @php
            $i++;
        @endphp
    @endforeach
    @else
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@endif