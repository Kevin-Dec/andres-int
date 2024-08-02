<tr id="ESP{{$dat->DEPA_ID}}">
    <td>{{$dat->DEPA_ID}}</td>
    <td>{{$dat->DEPA_NOMBRE}}</td>
    <td>{{$dat->paises->PAIS_NOMBRE}}</td>
    <td>{{$dat->DEPA_REGION}}</td>
    <td>
        @if ($dat->DEPA_ESTADO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif
    </td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="MakeRequestData('{{route('departamentos.crear')}}', '#modal-content', true, '#modal-used', 'POST',
            2, '', false, false, ['Id/{{$dat->DEPA_ID}}','Total/0','Accion/2','Contenedor/#ESP{{$dat->DEPA_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger"
        onclick="MakeRequestData('{{route('departamentos.delete-departamento')}}', '#ESP{{$dat->DEPA_ID}}', true, '', 'POST',
        3, '', true, false, ['NeedAsk/#DepartamentoDAlert', 'IdDepartamento/{{$dat->DEPA_ID}}'])"><i class="fa fa-trash-alt"></i></button>
    </td>
</tr>
