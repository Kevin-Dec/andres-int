
@if (count($data_req) == 0)
    <tr><td colspan="3"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
        @include('main.seccion_formulario.data')
    @endforeach
@endif

@include('helpers.paginador', ['Datos' => $data_req, 'cols' => 4])
