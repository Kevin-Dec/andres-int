@foreach ($Datos as $item)
    <tr id="item-{{$item->ID_ASIGNACION_TECNICOS}}">
        <td> <button class="btn btn-warning"
            onclick="MakeRequestData('{{route('proyectosactualizar.modal-editar', [$item->ID_ASIGNACION_TECNICOS])}}', '#modal-content', true, '#modal-used')">
            <i class="fas fa-edit"></i> </button> </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->IDENTIFICADOR}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->PROYECTO}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->TITULAR}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->FECHA_INGRESO}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->CATEGORIA}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->TECNICO}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->FECHA_ACTIVIDAD_SEGUN_SISTEMA}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->ACTIVIDAD_SEGUN_SISTEMA}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->SITUACION_ACTUAL}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->PROXIMO_PASO}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->FECHA_PROXIMO_PASO}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->FECHA_PROGRAMA_VISITA}} </td>
        <td class="text-wrap" style="width: 400px;"> {{$item->COMENTARIOS}} </td>
        <td> <span class="badge bg-success">ACTIVO</span> </td>
    </tr>

@endforeach


@include('helpers.paginador', ['cols' => 16])
