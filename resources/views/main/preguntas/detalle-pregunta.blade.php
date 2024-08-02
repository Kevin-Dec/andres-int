
<x-modal-card>

    @slot('titulo')
        Detalle de la pregunta
    @endslot

    @slot('body')

        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <tbody>
                    <tr>
                        <td class="text-right"> ID Pregunta </td>
                        <td class="text-muted"> {{$datos['info']->PREG_ID}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Pregunta </td>
                        <td class="text-muted"> {{$datos['info']->PREG_NOMBRE}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Estado </td>
                        <td class="text-muted">
                            @if($datos['info']->PREG_ACTIVO == 0 )
                                <i class="fas fa-circle text-danger"></i> Archivado
                            @else
                                <i class="fas fa-circle text-success"></i> Activo
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Sector </td>
                        <td class="text-muted"> {{$datos['info']->SECT_NOMBRE}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Categoriza </td>
                        <td class="text-muted"> {{$datos['info']->CATE_ID}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Tipo Entrada </td>
                        <td class="text-muted"> {{$datos['info']->TIPE_ENTRADA}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Sección del formulario </td>
                        <td class="text-muted"> {{$datos['info']->SECF_NOMBRE}} </td>
                    </tr>
                    <tr>
                        <td class="text-right"> Pregunta padre </td>
                        <td class="text-muted"> {{$datos['info']->nombre_padre}} </td>
                    </tr>
                </tbody>
            </table>
        </div>

    @endslot


    @slot('opciones')
        <a onclick="MakeRequestData('{{route('preguntas.configuracion', $datos['info']->PREG_ID)}}', '#modal-content', true)" class="px-2 col-sm-6 col-md-4 col-lg-3 btn btn-outline-secondary" data-toggle='tooltip' title="Configurar"> Configuración &nbsp; <i class="text-secundary fas fa-cogs"></i></a>
        <a onclick="MakeRequestData('{{route('preguntas.vista-previa', $datos['info']->PREG_ID)}}', '#modal-content', true)" class="px-2 col-sm-6 col-md-4 col-lg-3 btn btn-outline-info" data-toggle='tooltip' title="Vista previa"> Vista previa &nbsp; <i class="text-info fas fa-eye"></i></a>
        <a onclick="MakeRequestData('{{route('preguntas.editar', $datos['info']->PREG_ID)}}', '#modal-content', true, '#modal-used', 'POST',
                    2, '', false, false, ['_iddepende/{{$datos['info']->PRED_ID}}', 'contenedor/#pregunta-{{ $datos['info']->PREG_ID }}'])" class="px-2 col-sm-6 col-md-4 col-lg-3 btn btn-outline-warning" data-toggle='tooltip' title="Editar"> Editar &nbsp; <i class="text-warning fas fa-edit"></i></a>

        @if($datos['info']->PREG_ACTIVO == 0)
            <a onclick="abrirModal('{{route('preguntas.eliminar', $datos['info']->PREG_ID)}}')" class="px-2 col-sm-6 col-md-4 col-lg-3 btn btn-outline-success" data-toggle='tooltip' title="Incluir"> Incluir &nbsp;<i class="text-success fas fa-plus"></i></a>
        @else
            <a onclick="abrirModal('{{route('preguntas.eliminar', $datos['info']->PREG_ID)}}')" class="px-2 col-sm-6 col-md-4 col-lg-3 btn btn-outline-danger" data-toggle='tooltip' title="Archivar"> Archivar &nbsp;<i class="text-danger fas fa-archive"></i></a>
        @endif
    @endslot

</x-modal-card>
