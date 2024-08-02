@if (count($data_req) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td>
            Proyecto: {{$dat->PROY_NOMBRE}}<br>
            {{-- Titular:{{$dat->TITU_NOMBRE}}<br> --}}
            Fecha: {{date('d/m/Y', strtotime($dat->PROY_FCREACION))}}<br>
            Estado: {{$dat->ESTG_NOMBRE}}<br>
        </td>
        <td>
           {{$dat->CATE_NOMBRE}} 
        </td>
        <td>
            <a href="{{route('proyectos.detalle', $dat->PROY_ID)}}" class="btn" data-toggle='tooltip' title="Seguimiento del proyecto"> <i class="text-info fas fa-file-invoice"></i></a>            
        </td>
    </tr>
    @endforeach
@endif
