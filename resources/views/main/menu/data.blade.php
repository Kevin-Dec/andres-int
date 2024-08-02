<tr id="itemMenu-{{$dat->MENU_ID}}">
    <td>{{$dat->MENU_ID}}</td>
    <td>{{$dat->MENU_ETIQUETA}}</td>
    <td>{{$dat->MenuPadre}}</td>
    <td>
        @if ($dat->MENU_TIPO == 0)
            <span>Vista</span>
        @else
            @if ($dat->MENU_TIPO == 1)
                <span>Pestaña</span>
            @else
                @if ($dat->MENU_TIPO == 2)
                    <span>Modal</span>
                @endif
            @endif
        @endif
    </td>
    <td>
        <button class="col-auto btn btn-outline-warning" title="editar"
            onclick="openModal('{{ route('menus.modal') }}', 'POST', '', 'Id/{{$dat->MENU_ID}}', 'Total/2', 'Accion/2', 'Contenedor/#itemMenu-{{$dat->MENU_ID}}')">
            <i class="fas fa-edit"></i>
        </button>

        <button class="btn btn-danger"
            onclick="MakeRequestData('{{route('menus.eliminar')}}', '#itemMenu-{{$dat->MENU_ID}}', true, '', 'POST',
            3, '', true, false, ['NeedAsk/#MenuDAlert', 'Id/{{$dat->MENU_ID}}'])"><i class="fa fa-trash-alt"></i></button>
        </td>
    </td>
</tr>
