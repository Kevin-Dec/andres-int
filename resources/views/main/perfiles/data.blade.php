
    <tr id="Rol{{$dat->ROL_ID}}">
        <td>{{$dat->ROL_ID}}</td>
        <td>{{$dat->ROL_NOMBRE}}</td>
        <td>@if($dat->ROL_TIPO == 'I') INTERNO @else EXTERNO @endif</td>
        <td>@if($dat->ROL_VISIBLE) ACTIVO @else INACTIVO @endif</td>
        <td>
            <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
                onclick="MakeRequestData('{{route('perfiles.editar')}}', '#modal-content', true, '#modal-used', 'POST',
                2, '', false, false, ['Id/{{$dat->ROL_ID}}','Total/0','Accion/2','Contenedor/#Rol{{$dat->ROL_ID}}'])">
                <i class="fas fa-edit"></i>
            </button>

            <button type="button" class="btn btn-outline-primary" data-toggle='tooltip' title="menu"
            onclick="MakeRequestData('{{route('perfiles.menus')}}', '#modal-content', true, '#modal-used', 'POST',
            2, '', false, false, ['Id/{{$dat->ROL_ID}}'])">
                <i class="fas fa-sitemap"></i>
            </button>

            <button class="btn btn-danger" type="button"
                    onclick="MakeRequestData('{{route('perfiles.delete')}}', '#Rol{{$dat->ROL_ID}}', true,
                    '', 'POST', 3, '', false, false, ['NeedAsk/#DeleteProfile','Id/{{$dat->ROL_ID}}'])">
                <i class="fas fa-trash"></i>
            </button>

        </td>
    </tr>
