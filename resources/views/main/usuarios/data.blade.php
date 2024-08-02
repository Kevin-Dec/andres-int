@if (count($data_req) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td>{{$dat->USUA_ID}}</td>
        <td>{{$dat->USUA_LOGIN}}</td>
        <td>{{$dat->USUA_EMAIL}}</td>
        <td>{{$dat->perfiles->PERF_NOMBRE}}</td>
        <td>@if ($dat->USUA_ESTADO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif</td>
        <td>
            <form action="{{route('usuarios.eliminar', $dat->USUA_ID)}}" class="eliminar d-inline" method="POST">
                @csrf @method('delete')
                <button type="submit" class="btn btn-accion-tabla" data-toggle='tooltip' title="eliminar">
                    <i class="text-danger fa fa-trash"></i>
                </button>
            </form>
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
