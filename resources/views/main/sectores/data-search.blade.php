@if (count($data_req) == 0)
    <tr><td colspan="5"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    <div class="accordion" id="accordion-example">
        @php
            $Cont = 1;
            $Code = '';
            @endphp
            @foreach ($data_req as $dat)
                @if (Str::length($dat->SECT_CODIGO) > 2)
                <script>
                    $('#bodySectoresTable{{$Code}}').append('<tr id="Sector{{$dat->SECT_ID}}"><td>{{$dat->SECT_CODIGO}} - {{$dat->SECT_NOMBRE}}</td><td><button class="btn btn-outline-warning" data-toggle="tooltip" title="editar" onclick="openModal(\'{{route("sector.editar")}}\', \'POST\', \'Id/{{$dat->SECT_ID}}\',\'Total/0\',\'Accion/2\',\'Contenedor/Sector{{$dat->SECT_ID}}\')"><i class="fas fa-edit"></i></button></td><td></td></tr>');
                </script>
                    @php
                        continue;   
                    @endphp
                @else
                    @php
                        $Code = $dat->SECT_CODIGO;
                    @endphp
                @endif
                @include('main.sectores.data')
                @php
                $Cont++;
            @endphp
        @endforeach
        @include('helpers.paginador', ['Datos' => $data_req, 'cols' => 7]) 
    </div>
@endif