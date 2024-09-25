

    <tr id="itemUser-{{$dat->USUA_ID}}">
        <td>{{$dat->USUA_ID}}</td>
        <td>{{$dat->USUA_NOMBRE}}</td>
        <td>{{$dat->USUA_LOGIN}}</td>
        <td>{{$dat->roles->ROL_NOMBRE}}</td>
        <td>
            @if ($dat->TIPO_ID == 'P')
               <span class="badge bg-seconday">Externo</span>
            @else
               <span class="badge bg-primary">Interno</span>
            @endif
        </td>
        <td>@if ($dat->USUA_ACTIVO == 0)
            <span class="badge bg-danger">Inactivo</span>
        @else
            <span class="badge bg-success">Activo</span>
        @endif</td>
        <td>
            @if(in_array($dat->TIPO_ID, ['I', 'P']))
                @if (in_array(5, Session::get('privilegios')))
                    <button class="col-auto btn btn-outline-warning"
                        onclick="MakeRequestData('{{ route('usuario.modal') }}', '#modal-content', true, '#modal-used', 'POST',
                        2, '', false, false, ['Id/{{$dat->USUA_ID}}', 'Total/1','Contenedor/#itemUser-{{$dat->USUA_ID}}'])">
                        <i class="fas fa-edit"></i>
                    </button>
                @endif
            @else
                <span class="badge bg-secundary">No disponible</span>
            @endif
        </td>
    </tr>
