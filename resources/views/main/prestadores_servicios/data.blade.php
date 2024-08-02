@if (count($items) == 0)
    <tr><td colspan="8"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($items as $item)
    <tr id="Prestador-{{$item->id}}">
        <td>{{$item->id}}</td>
        <td style="width: 800px" class="text-wrap">{{$item->NOMBRE}}</td>
        <td style="width: 500px" class="text-wrap">{{$item->GRADO_ACADEMICO}}</td>
        <td>{{$item->NUMERO_DOCUMENTO}}</td>
        <td style="width: 500px" class="text-wrap">{{$item->TELEFONO}}</td>
        <td>{{$item->E_MAIL}}</td>
        <td>{{$item->FECHA_INGRESO}}</td>
        <td><button class="btn btn-outline-warning" onclick="openModal('{{route('prestadores.form')}}','POST', '','Id/{{$item->id}}','Contenedor/#Prestador-{{$item->id}}' )"> <i class="fa fa-edit"></i>  </button></td>
    </tr>
    @endforeach
@endif

@include('helpers.paginador', ['cols' => 8, 'Datos' => $items])
