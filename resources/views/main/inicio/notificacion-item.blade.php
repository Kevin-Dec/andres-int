@forelse ($Notificaciones as $item)

  <tr class="{{ $item->VISTO ? '' : 'row-selected' }}" >
    <td>{{$item->ASUNTO}}</td>
    <td>{{$item->FECHA_INSERT}}</td>
    <td>
        <a href="{{route('ver-notificacion-mail', [$item->ID_NOTIFICACION_MAIL])}}"
             class="btn colorSea text-white" target="_blank">
            <i class="fas fa-eye"></i>
        </a>
    </td>
</tr>  
@empty
    <tr> <td colspan="3">No se encontraron registros</td> </tr>
@endforelse

@include('helpers.paginador', ['Datos' => $Notificaciones])
