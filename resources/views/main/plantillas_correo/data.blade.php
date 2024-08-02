@if (count($data_req) == 0)
    <tr><td colspan="5"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
        @include('main.plantillas_correo.item')
    @endforeach
    @if (count($data_req) > 0)
    <tr><td colspan="5" class="pb-2 pt-2">
        <div class="d-flex justify-content-center bg-white">
            <p class="m-0 text-muted mt-2 float-left">Mostrando <span>{{($data_req->currentpage()-1)*$data_req->perpage()+1}}</span> a <span>{{$data_req->currentpage()*$data_req->perpage()}}</span> de <span>{{$data_req->total()}}</span> registros</p>
            <div class="mt-1 mb-0">{!! $data_req->links() !!}</div>
        </div>
    </td></tr>
    @endif
@endif
