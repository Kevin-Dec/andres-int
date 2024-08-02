
<x-modal-card>

    @slot('titulo')
        Vista previa
    @endslot

    @slot('body')

    {{-- nombre de tabs --}}
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Opciones</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Categorización</button>
        </li>
    </ul>
    {{-- contenido de tabs --}}
    <div class="tab-content" id="myTabContent">
        {{-- Opciones --}}
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

            <div class="m-3">

                <div class="mb-3 d-flex justify-content-between">
                    @if($datos['pregunta']->TIPE_ID == 2)
                    <a onclick="abrirModal('{{route('preguntas-opcion.crear', [$datos['pregunta']->PREG_ID ] )}}')" class="btn btn-primary" data-toggle='tooltip' title="Agregar"> Nuevo &nbsp; <i class="fas fa-plus"></i></a>
                    @endif
                    <a onclick="MakeRequestData('{{route('preguntas.detalle', $datos['pregunta']->PREG_ID )}}', '#modal-content', true)" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
                </div>

                @if($datos['pregunta']->TIPE_ID != 2)
                <h3 class="text-muted text-center mt-3">Esta pregunta no puede contener opciones</h3>
                @endif

                @if(count($datos['opciones']) == 0)
                <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                @else


                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped" id="data-table">
                        <thead>
                            <tr>
                                <th>N° PREGUNTA</th>
                                <th>N° OPCIÓN</th>
                                <th>OPCIÓN</th>
                                <th>ACTIVO</th>
                                <th>ACCIONES</th>
                                <th class="w-1"></th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datos['opciones'] as $key => $item)
                            <tr>
                                <td>{{$item->PREG_ID}}</td>
                                <td class="text-muted">{{$item->PREO_ID}}</td>
                                <td class="text-muted">{{$item->OPCI_NOMBRE}}</td>
                                <td>
                                    @if ($item->PREO_ACTIVO == 0)
                                    <span class="badge bg-danger">Inactivo</span>
                                    @else
                                    <span class="badge bg-success">Activo</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{$item->TIPE_ENTRADA}}</td>
                                <td>
                                    <a onclick="abrirModal('{{route('preguntas-opcion.editar', [$item->PREO_ID] )}}')" class="btn" data-toggle='tooltip' title="Editar"> <i class="text-warning fas fa-edit"></i></a>
                                </td>
                                <td>
                                    <a onclick="abrirModal('{{route('preguntas.preguntas_hijas', $datos['pregunta']->PREG_ID )}}', null ,'POST', {{ $item->PREO_ID }}, 'si')" class="btn" data-toggle='tooltip' title="Información"> <i class="text-info fas fa-info-circle"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

                @endif
            </div>
        </div>
        {{-- fin contenido Opciones --}}

        {{-- Categorizacion --}}
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <div class="m-3">
                <div class="mb-3 d-flex justify-content-between">
                    <a onclick="abrirModal('{{route('preguntas-categorizacion.crear', [$datos['pregunta']->TIPE_ID] )}}')" class="btn btn-primary" data-toggle='tooltip' title="Agregar"> Nuevo &nbsp; <i class="fas fa-plus"></i></a>
                    <a onclick="MakeRequestData('{{route('preguntas.detalle', $datos['pregunta']->PREG_ID )}}', '#modal-content', true)" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
                </div>

                @if(count($datos['categorizaciones']) == 0)
                <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                @else

                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped" id="data-table">
                        <thead>
                            <tr>
                                <th>SECTOR</th>
                                <th>PREGUNTA</th>
                                <th>OPCIÓN</th>
                                <th>CATEGORIZACION</th>
                                <th>VI</th>
                                <th>VF</th>
                                <th>PONDERACIÓN</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datos['categorizaciones'] as $key => $item)
                            <tr>
                                <td class="text-muted">{{$item->SECT_NOMBRE}}</td>
                                <td class="text-muted">{{$item->PREG_NOMBRE}}</td>
                                <td class="text-muted">{{$item->OPCI_NOMBRE}}</td>
                                <td class="text-muted">{{$item->CATE_NOMBRE}}</td>

                                <td class="text-muted">{{$item->PREC_VI}}</td>
                                <td class="text-muted">{{$item->PREC_VF}}</td>
                                <td class="text-muted">{{$item->PREC_PONDERACION}}</td>
                                <td>
                                    <a onclick="MakeRequestData('{{route('preguntas-categorizacion.editar', [$item->PREC_ID] )}}', '#modal-content', true)" class="btn" data-toggle='tooltip' title="Editar"> <i class="text-warning fas fa-edit"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>


                </div>
                @endif
            </div>
        </div>


    </div>
    @endslot

    @slot('opciones')
    @endslot

</x-modal-card>
