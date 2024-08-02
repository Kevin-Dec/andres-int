<tr id="Sector{{$dat->SECT_ID}}">
    <td>{{$dat->SECT_CODIGO}} - {{$dat->SECT_NOMBRE}}</td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="openModal('{{route('sector.editar')}}', 'POST', 'Id/{{$dat->SECT_ID}}','Total/0','Accion/2','Contenedor/Sector{{$dat->SECT_ID}}')">
            <i class="fas fa-edit"></i>
        </button>
    </td>
</tr>