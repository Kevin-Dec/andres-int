@forelse ($data_req as $dat)


<tr id="itemUser-{{$dat->USUA_ID}}">
    <td>{{$dat->USUA_ID}}</td>
    <td id="name-user-{{$dat->USUA_ID}}">{{$dat->USUA_NOMBRE}}</td>
    <td>
        <button class="btn btn-success" type="button" onclick="AddUser({{$dat->USUA_ID}})">
            <i class="fas fa-plus"></i>
        </button>
    </td>
</tr>


@empty
    <tr>
        <td colspan="3" class="text-center">No se encontraron registros</td>
    </tr>
@endforelse

@include('helpers.paginador', ['Datos' => $data_req, 'cols' => 3])
