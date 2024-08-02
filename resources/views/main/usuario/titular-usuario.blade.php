@forelse ($data_req as $dat)


<tr id="itemUser-{{$dat->USUA_ID}}">
    <td>
        @if($dat->USUA_ACTIVO==1)
            <i class="fa fa-check text-success" aria-hidden="true"></i>
        @else
        <i class="fa fa-times text-danger" aria-hidden="true"></i>
        @endif
        <!--{{$dat->USUA_ID}}</td>-->
    <td id="name-user-{{$dat->USUA_ID}}">{{$dat->USUA_NOMBRE}}</td>
    <td id="mail-user-{{$dat->USUA_ID}}">{{$dat->USUA_LOGIN}}</td>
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
