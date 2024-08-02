@if (count($data_req) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td>{{$dat->PROY_ID}}</td>
        <td>
            Nombre: {{$dat->PROY_NOMBRE}}<br>
            Titular: {{$dat->titulares->TITU_NOMBRE}}<br>
            Fecha de ingreso: {{$dat->PROY_FCREACION}}<br>
            Evaluador ambiental: <span class="badge bg-danger">No asignado</span>
        </td>
        <td>
            {{$dat->estado_general->ESTG_NOMBRE}}
        </td>
        <td>
            {{$dat->actividades->ACTI_NOMBRE}}
        </td>
        <td>
            @if (is_null($dat->PROY_FACTIVIDAD))
                <span class="badge badge-secundary">NO DISPONIBLE</span>
            @else
                {{date('d/m/Y', strtotime($dat->PROY_FACTIVIDAD))}}  
            @endif
        </td>
        <td>
           {{$dat->categorizacion->CATE_NOMBRE}} 
        </td>
        <td>
            <span class="badge badge-secundary">NO DISPONIBLE</span>
        </td>
    </tr>
    @endforeach
    @if (count($data_req) > 0)
    <tr><td colspan="6" class="pb-2 pt-2">
        <div class="d-flex justify-content-center bg-white">
            <p class="m-0 text-muted mt-2 float-left">Mostrando <span>{{($data_req->currentpage()-1)*$data_req->perpage()+1}}</span> a <span>{{$data_req->currentpage()*$data_req->perpage()}}</span> de <span>{{$data_req->total()}}</span> registros</p>
            <div class="mt-1 mb-0">{!! $data_req->links() !!}</div>
        </div>
    </td></tr>
    @endif
@endif
