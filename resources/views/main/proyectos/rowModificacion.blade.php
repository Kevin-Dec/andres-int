<tr id="Item{{$Modificacion->MODE_ID}}">
    <td>{{$Modificacion->TIPM_TIPO}}</td>
    <td>
        <button type="button" class="btn btn-danger" onclick="setDataTab('{{route('modificacion-evaluacion-delete',[$Modificacion->MODE_ID])}}', 'Item{{$Modificacion->MODE_ID}}')"><i class="fas fa-trash"></i></button>
    </td>
</tr>