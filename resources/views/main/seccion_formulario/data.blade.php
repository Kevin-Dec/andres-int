<tr id="itemSeccion-{{$dat->SECF_ID}}">
    <td>{{$dat->SECF_ID}}</td>
    <td>{{$dat->SECF_NOMBRE}}</td>
    <td>{{$dat->SECF_ORDEN}}</td>
    <td>
        <button class="col-auto btn btn-outline-warning"
            onclick="MakeRequestData('{{ route('seccion_formulario.modal') }}', '#modal-content', true, '#modal-used', 'POST',
                        2, '', false, false, ['Id/{{$dat->SECF_ID}}', 'Total/0','Contenedor/#itemSeccion-{{$dat->SECF_ID}}'])">
            <i class="fas fa-edit"></i>
        </button>

        <button class="btn btn-danger"
            onclick="MakeRequestData('{{route('seccion_formulario.eliminar')}}', '#itemSeccion-{{$dat->SECF_ID}}', true, '', 'POST',
            3, '', true, false, ['NeedAsk/#SeccionDAlert', 'Id/{{$dat->SECF_ID}}'])"><i class="fa fa-trash-alt"></i></button>
        </td>
</tr>
