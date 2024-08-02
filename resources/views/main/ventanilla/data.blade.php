{{-- @if (count($Noty) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else --}}
    @php $Contador = 0; @endphp
    @foreach($Notificaciones as $Noty)
        @php $Contador++; @endphp

        @if($Noty->TipoView == 0)
            @include('main.ventanilla.viewlist1')
        @else
            @include('main.ventanilla.viewlist2')
        @endif
    @endforeach
    {{-- @if (count($data_req) > 0)
    <tr><td colspan="6" class="pb-2 pt-2">
        <div class="d-flex justify-content-center bg-white">
            <p class="m-0 text-muted mt-2 float-left">Mostrando <span>{{($data_req->currentpage()-1)*$data_req->perpage()+1}}</span> a <span>{{$data_req->currentpage()*$data_req->perpage()}}</span> de <span>{{$data_req->total()}}</span> registros</p>
            <div class="mt-1 mb-0">{!! $data_req->links() !!}</div>
        </div>
    </td></tr>
    @endif
@endif --}}