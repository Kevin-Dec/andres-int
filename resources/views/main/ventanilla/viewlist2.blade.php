
@php $Contador = 0; @endphp
@foreach($Notificaciones as $Noty)
    @php $Contador++; @endphp

    <tr>
        <td class="text-wrap" style="width: 450px;"><span id="Item{{$Contador}}-Tipo">{{$Noty->ID}}</span></td>

        <td hidden>
            <span class="d-none" hidden id="Item{{$Contador}}-IdItem">{{$Noty->DOCU_ID}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-Descripcion">{{$Noty->DOCU_DESCRIPCION}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-IdEvaluacion">{{$Noty->EVAL_ID}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-IdProyecto">{{$Noty->PROY_ID}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-Adjunto">{{$Noty->ADJUNTO}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-TipoDoc">{{$Noty->TIPO}}</span>
        </td>

        <td class="text-wrap" style="width: 450px;">{{$Noty->PROY_NOMBRE}}</td>
        <td>{{$Noty->FECHA}}</td>
        <td>{{$Noty->CATEGORIA}}</td>

        <td class="text-wrap" style="width: 450px;"><p class="small text-justify">{{$Noty->NOTAS}}</p></td>

        <td>
            <a class="btn colorSea"  href="{{ DocMigrado($Noty->ADJUNTO, $Noty->DOCU_MIGRADO) }}" target="_blank"><i class="fas fa-cloud-download-alt text-white"></i></a>
            <button class="btn btn-success" onclick="MakeRequestData('{{route('aviso_noti.modalTitular', [$Noty->PROY_ID, $Noty->CATE_ID, $Noty->ACTI_ID, 1, $Contador, $Noty->TIPO, $Noty->USUA_ID, $Noty->DOCU_ID])}}', '#modal-content', true, '#modal-used')"><i class="fas fa-thumbs-up"></i></i></button>
            <button class="btn btn-danger" onclick="MakeRequestData('{{route('aviso_noti.modalTitular', [$Noty->PROY_ID, $Noty->CATE_ID, $Noty->ACTI_ID, 0, $Contador, $Noty->TIPO, $Noty->USUA_ID, $Noty->DOCU_ID])}}', '#modal-content', true, '#modal-used')"><i class="fas fa-thumbs-down"></i></i></button>
        </td>
    </tr>

@endforeach


@include('helpers.paginador', ['Datos' => $Notificaciones, 'cols' => 6])
