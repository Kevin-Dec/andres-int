@if (count($data_req) == 0)
    <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
@else
    @foreach ($data_req as $dat)
    <tr>
        <td>{{$dat->PROY_ID}}</td>
        <td class="text-wrap" style="width: 600px;">
            <strong>Identificador: </strong> {{$dat->PROY_INICIALIDENTIFICADOR.$dat->PROY_IDENTIFICADOR. '-' . $dat->PROY_ANIOIDENTIFICADOR}}@if($dat->PROY_ITEM_VUC !=null)==> <span class="badge bg-secondary">Trámite : {{ $dat->TRAMITE_DTC}}</span> @else  @endif <br>
            <strong>Nombre: </strong>{{$dat->PROY_NOMBRE}}<br>
            <strong>Titular: </strong>{{$dat->TITU_NOMBRE}}<br>
            <strong>Fecha de ingreso:</strong> {{$dat->PROY_FCREACION}}<br>
            <strong>Evaluador ambiental:</strong>@if($dat->PROY_EVALUADORTEC == '')<span class="badge bg-danger">No asignado</span> @else <span class="badge bg-success">{{$dat->PROY_EVALUADORTEC}}</span> @endif
        </td>
        <td class="text-wrap" style="width: 450px;">
            <!-- ESTADO DEL PROYECTO -->
            {{$dat->ESTG_NOMBRE}}
        </td>
        <td class="text-wrap" style="width: 450px;">
            {{$dat->ACTI_NOMBRE}}
        </td>
        <td>
            @if (is_null($dat->PROY_FACTIVIDAD))
                <span class="badge badge-secundary">NO DISPONIBLE</span>
            @else
                {{date('d/m/Y', strtotime($dat->PROY_FACTIVIDAD))}}
            @endif
        </td>
        <td>
           {{$dat->CATE_NOMBRE}}
        </td>
        <td>
            @if($dat->PROY_ITEM_VUC !=null)
                <h3><span class="badge bg-secondary">DTC</h3>
            @elseif ($dat->CATEGORIZACION == 1)
                 <h3><span class="badge heartBeat text-white" style="height:35px; background-color:#030F4F">NUEVA<br>CATEGORIZACION</h3>
            @else
                <h3><span class="badge bg-info">SISTEMA</h3>
            @endif

        </td>
        <td>
            @if (in_array(44, Session::get('privilegios')))
                <a href="{{route('proyectos.detalle', $dat->PROY_ID)}}" class="btn" data-toggle='tooltip' title="Seguimiento del proyecto"> <i class="text-info fas fa-file-invoice"></i> </a>
            @endif

            @if(in_array(10, Session::get('privilegios')))
                <div class="dropdown">
                    <button type="button" class="btn btn-green" data-bs-toggle="dropdown" aria-expanded="true">
                        <i class="fas fa-cogs"></i>
                    </button>
                    <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 38px, 0px); top: 0px; left: 0px; will-change: transform;">
                        @if(in_array(34, Session::get('privilegios')))
                           <a class="dropdown-item badge-purple-n padlist" valor="0" style="cursor: pointer;" onmouseover="this.style.backgroundColor = 'whitesmoke';" onmouseout="this.style.backgroundColor = '' " onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 1])}}', '#modal-content', true, '#modal-used')">Aceptar o anular tramite</a>
                        @endif
                        @if(in_array(35, Session::get('privilegios')))
                           <a class="dropdown-item badge-primary padlist" valor="1" style="cursor: pointer;" onmouseover="this.style.backgroundColor = 'whitesmoke';" onmouseout="this.style.backgroundColor = ''"  onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 2])}}', '#modal-content', true, '#modal-used')">Abandonar tramite</a>
                        @endif
                        @if(in_array(36, Session::get('privilegios')))
                           <a class="dropdown-item badge-orange-n padlist" valor="2" style="cursor: pointer;" onmouseover="this.style.backgroundColor = 'whitesmoke';" onmouseout="this.style.backgroundColor = ''" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 3])}}', '#modal-content', true, '#modal-used')" >Modificación de resolución</a>
                        @endif
                        @if(in_array(37, Session::get('privilegios')))
                           <a class="dropdown-item badge-red-n padlist" valor="3" style="cursor: pointer;" onmouseover="this.style.backgroundColor = 'whitesmoke';" onmouseout="this.style.backgroundColor = ''" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 4])}}', '#modal-content', true, '#modal-used')" >Recurso de revisión</a>
                        @endif
                        @if(in_array(38, Session::get('privilegios')))
                           <a class="dropdown-item badge-info padlist" valor="4" style="cursor: pointer;" onmouseover="this.style.backgroundColor = 'whitesmoke';" onmouseout="this.style.backgroundColor = ''" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 5])}}', '#modal-content', true, '#modal-used')" >Auditorias e inspecciones</a>
                        @endif
                    </div>
                </div>
            @endif
        </td>
    </tr>
    @endforeach

    <tr>
        <td>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
        </td>
    </tr>

    @include('helpers.paginador', ['Datos' => $data_req, 'cols' => 7])
@endif

