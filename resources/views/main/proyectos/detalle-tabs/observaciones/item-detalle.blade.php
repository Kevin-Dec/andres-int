@foreach ($Observaciones as $item)
    <tr>
        <td> {{$item->DETO_OBSERVACION}} </td>
        <td> {{$item->ESTU_NOMBRE}} </td>
        <td> {{$item->DETO_TIPO}} </td>
    </tr>
@endforeach
