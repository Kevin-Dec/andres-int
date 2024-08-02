

@foreach ($Info as $item)
    <tr id="item-{{$item->id}}">

        @if ($showbtn)
            <td> <button class="btn btn-warning"
                onclick="MakeRequestData('{{route('cargatrabajo.modal', [$item->id])}}', '#bigmodal-content', true, '#bigmodal-used')">
                <i class="fas fa-edit"></i> </button> </td>
        @endif

        <td>{{$item->PRDX}}</td>
        <td>{{$item->GRUPO_TECNICO}}</td>
        <td>{{$item->TECNICO}}</td>
        <td>{{$item->IDENTIFICADOR}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->PROYECTO}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->TITULAR}}</td>
        <td>{{$item->CATEGORIZACION}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->INSTITUCION_INTERESADA}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->ESTADO_GENERAL}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->ACTIVIDAD}}</td>
        <td>{{$item->FECHA_ACTUALIZACION_ACTIVIDAD}}</td>
        <td>{{$item->PROXIMO_PASO}}</td>
        <td>{{$item->FECHA_PROXIMO_PASO}}</td>
        <td class="text-wrap" style="width: 500px;">{{$item->COMENTARIOS}}</td>
    </tr>
@endforeach

@if ($showbtn)
    @include('helpers.paginador', ['cols' => 16, 'Datos' => $Info])
@endif
