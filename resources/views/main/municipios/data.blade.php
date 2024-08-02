<tr id="Mun{{$dat->MUNI_ID}}">
    <td>{{$dat->MUNI_ID}}</td>
    <td>{{$dat->MUNI_NOMBRE}}</td>
    <td>{{$dat->departamentos->DEPA_NOMBRE}}</td>
    <td>@if ($dat->MUNI_ESTADO == 0)
        <span class="badge bg-danger">Inactivo</span>
    @else
        <span class="badge bg-success">Activo</span>
    @endif</td>
    <td>
        <button class="btn btn-outline-warning" data-toggle='tooltip' title="editar"
            onclick="MakeRequestData('{{route('municipios.crear')}}', '#modal-content', true, '#modal-used', 'POST',
            2, '', false, false, ['Id/{{$dat->MUNI_ID}}','Total/0','Accion/2','Contenedor/#Mun{{$dat->MUNI_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-outline-danger"
        onclick="MakeRequestData('{{route('municipios.delete-municipio')}}', '#Mun{{$dat->MUNI_ID}}', true, '', 'POST',
        3, '', true, false, ['NeedAsk/#GrupoDAlert', 'IdMunicipio/{{$dat->MUNI_ID}}'])"><i class="fa fa-trash-alt"></i></button>
    </td>
</tr>
