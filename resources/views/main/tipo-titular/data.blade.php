<tr id="Tipo{{$dat->TIPT_ID}}">
    <td>{{$dat->TIPT_ID}}</td>
    <td>{{$dat->TIPT_NOMBRE}}</td>
    <td>{{$dat->TIPT_TIPO}}</td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="MakeRequestData('{{route('tipo_titular.crear')}}', '#modal-content', true, '#modal-used', 'POST',
            2, '', false, false, ['Id/{{$dat->TIPT_ID}}','Total/0','Accion/2','Contenedor/#Tipo{{$dat->TIPT_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger" onclick="
        MakeRequestData('{{route('tipo_titular.delete-tipo')}}', '#Tipo{{$dat->TIPT_ID}}', true, '#modal-used', 'POST',
                3, '', false, false, ['NeedAsk/#GrupoDAlert', 'IdTipotitular/{{$dat->TIPT_ID}}'])"><i class="fa fa-trash-alt"></i></button>
    </td>
</tr>
