<tr id="Tecnic{{$dat->TECN_ID}}">
    <td>{{$dat->TECN_ID}}</td>
    <td>{{$dat->TECN_ALIAS}}</td>
    <td>{{$dat->supervisor}}</td>
    <td>{{$dat->GRUE_NOMBRE}}</td>
    <td>{{$dat->abogado}}</td>
    <td>
        @if ($dat->TECN_SUPERVISOR == 0)
            <span class="badge bg-indigo">Técnico</span>
        @else
            <span class="badge bg-warning">Supervisor</span>
        @endif
    </td>
    <td>{{$dat->TECN_SUPERVISORCATEGORIA}}</td>
    <td>
        @if ($dat->TECN_ACTIVO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif
    </td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="MakeRequestData('{{ route('tecnicos.crear') }}', '#modal-content', true,
            '#modal-used', 'POST', 2, '', false, false, ['Id/{{$dat->TECN_ID}}', 'Total/0', 'Accion/3', 'Contenedor/#Tecnic{{$dat->TECN_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger"
        onclick="MakeRequestData('{{route('tecnicos.delete-tecnico')}}', '#Tecnic{{$dat->TECN_ID}}', true, '', 'POST',
        3, '', true, false, ['NeedAsk/#TecnicoDAlert', 'IdTecnico/{{$dat->TECN_ID}}'])"><i class="fa fa-trash-alt"></i></button>
    </td>
</tr>
