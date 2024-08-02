@if (count($data_req) == 0)
    <tr><td colspan="10"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->ID_PROGRAMACION_TECNICO }} </h4>
        </td>
        <td class="text-wrap" style="width: 600px;">
            <h4 class="font-weight-bold my-0 py-0"><span class="text-muted my-0 py-0"></span> {{ $dat->GRUE_NOMBRE }} </h4>

        </td>
        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->TECN_ALIAS}} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{ $dat->PROY_INICIALIDENTIFICADOR}}{{ $dat->PROY_IDENTIFICADOR}}-{{ $dat->PROY_ANIOIDENTIFICADOR}} {{$dat->PROY_NOMBRE}} </h4>
        </td>

        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->ACTIVIDAD}} </h4>
        </td>

        <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($dat->FECHA_INICIO)->format('d/m/Y') }}</h4>
        </td>

         <td>
            <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($dat->FECHA_FIN)->format('d/m/Y') }}</h4>
        </td>


        <td class="text-wrap" style="width: 500px;">
            <h4 class="font-weight-bold my-0 py-0"> {{$dat->NOTAS}}</h4>
        </td>

        
            @switch($dat->ID_ESTADO_PROG)
                @case(11)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-secundary">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(1)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-danger">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(2)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(3)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(4)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(5)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(6)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(7)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(8)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(9)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-info">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

                @case(10)
                    <td class="text-wrap" style="width: 500px;">
                        <h4 class="font-weight-bold my-0 py-0 "><span class="badge bg-success">{{$dat->ESTADO}}</span> </h4>
                    </td>
                @break

            @endswitch
        
        <td>
            @if($dat->ELABORADO==0)
                <a href='#' onclick="openModal('{{ route('programacion.evaluacion',$dat->ID_PROGRAMACION_TECNICO)}}','GET')" class="btn btn-outline-warning" >
                    <i class="fas fa-edit"></i>
                </a>

            @else
                <span class="badge bg-warning">EVALUADO</span> 
            @endif    
        </td>
    </tr>
    @endforeach
    @if (count($data_req) > 0)
    <tr><td colspan="10" class="pb-2 pt-2">
        <div class="d-flex justify-content-center">
            <nav aria-label="Page navigation example">
                <ul class="pagination">

                </ul>
            </nav>
        </div>
    </td></tr>
    @endif
@endif


@include('helpers.paginador', ['cols' => 10, 'Datos' => $data_req])