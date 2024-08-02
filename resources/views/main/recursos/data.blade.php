@if (count($data_req) == 0)
    <tr><td colspan="9"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td>{{$dat->RECU_ID}}</td>
        <td>{{$dat->RECU_NOMBRE}}</td>
        <td>{{$dat->modulos->MODU_NOMBRE}}</td>
        <td>{{$dat->RECU_MODELO}}</td>
        <td>{{$dat->RECU_URL}}</td>
        <td>@if ($dat->RECU_TIPO == 0)
            <span class="badge bg-primary">Pantalla</span>
        @else
            <span class="badge bg-purple">Interno</span>
        @endif</td>
        <td>@if ($dat->RECU_UBICACON == 0)
            <span class="badge bg-primary">Administrador</span>
        @else
            <span class="badge bg-purple">Ventanilla</span>
        @endif</td>
        <td>@if ($dat->RECU_ACTIVO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif</td>
        <td>
            <a href="{{route('recursos.editar', $dat->RECU_ID)}}" class="editar btn" data-toggle='tooltip' title="editar">
                <i class="text-warning fas fa-edit"></i>
            </a>
            <form action="{{route('recursos.eliminar', $dat->RECU_ID)}}" class="eliminar d-inline" method="POST">
                @csrf @method('delete')
                <button type="submit" class="btn" data-toggle='tooltip' title="eliminar">
                    <i class="text-danger fa fa-trash"></i>
                </button>
            </form>
        </td>
    </tr>
    @endforeach
    @if (count($data_req) > 0)
    <tr><td colspan="9" class="pb-2 pt-2">
        <div class="d-flex justify-content-center bg-white">
            <p class="m-0 text-muted mt-2 float-left">Mostrando <span>{{($data_req->currentpage()-1)*$data_req->perpage()+1}}</span> a <span>{{$data_req->currentpage()*$data_req->perpage()}}</span> de <span>{{$data_req->total()}}</span> registros</p>
            <div class="mt-1 mb-0">{!! $data_req->links() !!}</div>
        </div>
    </td></tr>
    @endif
@endif
