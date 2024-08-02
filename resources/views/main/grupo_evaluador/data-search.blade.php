@if (count($data_req) == 0)
    <tr><td colspan="5"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
        @include('main.grupo_evaluador.data')
    @endforeach    
    @include('helpers.paginador', ['Datos' => $data_req, 'cols' => 7])                 
@endif