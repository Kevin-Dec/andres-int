<tr id="rowPlantilla-{{$dat->FORC_ID}}">
    <td>{{$dat->FORC_ID}}</td>
    <td>{{$dat->FORC_NOMBRE}}</td>
    <td>{{$dat->FORC_ASUNTO}}</td>
    <td>@if ($dat->FORC_ACTIVO == 0)
        <span class="badge bg-danger">Inactivo</span>
    @else
        <span class="badge bg-success">Activo</span>
    @endif</td>
    <td>
        <button onclick="MakeRequestData('{{route('plantillas.modal')}}', '#modal-content', true, '#modal-used', 'POST',
    2, '', false, true, ['Id/{{$dat->FORC_ID}}','Contenedor/#rowPlantilla-{{$dat->FORC_ID}}'])" class=" btn" data-toggle='tooltip' title="editar">
            <i class="text-warning fas fa-edit"></i>
        </button>
    </td>
</tr>
