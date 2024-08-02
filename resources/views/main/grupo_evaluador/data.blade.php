<tr id="Grup{{$dat->GRUE_ID}}">
    <td>{{$dat->GRUE_ID}}</td>
    <td>{{$dat->GRUE_NOMBRE}}</td>
    <td>
        @if ($dat->GRUE_ACTIVO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif
    </td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="MakeRequestData('{{ route('grupo_evaluador.crear') }}', '#modal-content', true,
            '#modal-used', 'POST', 2, '', false, false, ['Id/{{$dat->GRUE_ID}}', 'Total/0', 'Accion/3', 'Contenedor/#Grup{{$dat->GRUE_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger" onclick="AppendDataRequest('{{route('grupo_evaluador.delete-grupo')}}','post','','#Grup{{$dat->GRUE_ID}}',1, 'NeedAsk/#GrupoDAlert', 'IdGrupo/{{$dat->GRUE_ID}}')"><i class="fa fa-trash-alt"></i></button>
    </td>
</tr>
