@extends('layouts.template')
{{-- @section('pretittle', 'Vista general') --}}
{{-- @section('tittle', 'PREGUNTAS') --}}
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
    <script src="https://storage.googleapis.com/documentos-varios/LIBRERIAS/jquery.qrcode.min.js" type="text/javascript"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" >
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@endsection
@section('content')

<label class="d-none" hidden id="DocumentAlert">¿Estas seguro que quires eliminar el documento?</label>


    @if(in_array(44, Session::get('privilegios')))
    <div class="card">
        <div class="row d-flex align-items-center my-3 mx-3">
            <div class="col-sm-12 col-md-2">
                <a href="#" onclick="window.history.back()" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i
                        class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
            </div>

           @if(in_array(32, Session::get('privilegios')))
                @if($proyecto->PRIORIDAD == 0)
                    <div class="col-auto ms-auto d-print-none estado_titular" id="resultado-titular" style="text-align: left">
                        <div class="input-group">
                            <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">Seguimiento</button>
                            <div class="dropdown-menu" style="margin: 0px;">
                                <a href="{{ route('prioridad-proyecto', [$proyecto->PROY_ID,1]) }}"  class="dropdown-item text-success btn" data-toggle='tooltip'
                                    title="aprobar"
                                    >
                                    <i class="text-success fas fa-check"></i>&nbsp;&nbsp;Marcar seguimiento
                                </a>
                            </div>
                        </div>
                        <br>
                        <span style="text-align: right" class="badge bg-secondary">Seguimiento</span>
                    </div>

                @else
                    <div class="col-auto ms-auto d-print-none estado_titular" id="resultado-titular" style="text-align: left">
                        <div class="input-group">
                            <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">Seguimiento</button>
                            <div class="dropdown-menu" style="margin: 0px;">
                                <a href="{{ route('prioridad-proyecto', [$proyecto->PROY_ID,0]) }}"  class="dropdown-item text-danger btn" data-toggle='tooltip'
                                    title="aprobar">
                                    <i class="text-danger fas fa-times-circle"></i>&nbsp;&nbsp;Desmarcar Seguimiento
                                </a>
                            </div>
                        </div>
                    <br>
                        <span style="text-align: right" class="badge bg-danger">Seguimiento</span>
                    </div>

                @endif
            @endif

            <div class="col-sm-12 col-md-12">
                <div class="row d-flex justify-content-center my-0 py-0">
                    <h1 class="text-center font-weight-bold text-secundary my-0 py-0">
                        {{ $proyecto->PROY_INICIALIDENTIFICADOR }}{{ $proyecto->PROY_IDENTIFICADOR }}-{{ $proyecto->PROY_ANIOIDENTIFICADOR }}
                    </h1>
                </div>
                <div class="row d-flex justify-content-center my-0 py-0 ">
                    <h1 id="lblNombreProyectoTitulo" class="text-center font-weight-bold my-0 py-0">
                        {{ $proyecto->PROY_NOMBRE }} </h1>
                </div>
                <div class="row d-flex justify-content-center my-0 py-0">
                    <p class="text-muted text-center my-0 py-0">Nombre proyecto</p>
                </div>

            </div>

        </div>


        <hr class="bg-secundary shadow border-4 border-top border-secundary my-0">

        <div class="card">
            <div class="card-body">
                <div class="row">
                    {{-- col-sm-12 col-md-4 mb-sm-3 --}}
                    <div class="col-sm-12 col-md-12 mb-sm-3 col-xl-4">
                        <div class="col-sm-4 col-md-6">
                            @if (in_array(11, Session::get('privilegios')))
                                <a onclick="MakeRequestData('{{ route('proyecto-actividad.crearactividad', [$evaluacionActiva]) }}', '#modal-content', true, '#modal-used', 'POST',
                                        2, '', false, false, ['_iddepende/{{ $proyecto->PROY_ID }}'])"
                                    class="btn btn-primary" data-toggle='tooltip' title="Seleccionar">Seleccionar
                                    procesos</a>
                            @endif
                        </div><br>
                        <div class="card">
                            <div class="row col-12 m-0 p-0">
                                <div class="card-body px-4 col-xl-12 col-md-6 col-sm-6">
                                    <div class="row  mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-info"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Información General</h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-0">

                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ \Carbon\Carbon::parse($proyecto->PROY_FCREACION)->format('d/m/Y') }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Fecha creación</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> $ {{ $proyecto->PROY_MONTO }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Monto proyecto</p>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->SECT_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Sector del proyecto</p>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->ESTG_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Estado</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->ACTI_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Actividad</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold text-justify my-0 py-0">
                                                        {{ $proyecto->PROY_DESCRIPCION }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Descripción</p>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <a href="{{ route('proyectos.detalle.cate', $proyecto->PROY_ID) }}"
                                            class="btn btn-secondary mt-2" data-toggle='tooltip'
                                            title="Detalle preguntas de categorización"> Detalle preguntas de categorización
                                            &nbsp; <i class="fas fa-chevron-right"></i> </a>
                                        <div class="col-sm-12 col-md-6">
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-map-marked"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Ubicación</h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $proyecto->PROY_DIRECCION }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Dirección</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6 d-flex align-items-end justify-content-center">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">

                                                    <p>
                                                    <div class="col-12 row m-0 p-0">

                                                        <button class="col-auto btn btn-outline-secondary" type="button"
                                                            data-bs-toggle="collapse" data-target="#collapseExample"
                                                            aria-expanded="false" aria-controls="collapseExample">
                                                            <i class="fas fa-stream"></i> &nbsp; Coordenadas GPS
                                                        </button>
                                                        <button class="col-auto btn btn-outline-primary"
                                                            onclick="
                                                                MakeRequestData('{{ route('modal-ubicacion') }}', '#modal-content', true, '#modal-used')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                    </p>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse" id="collapseExample">
                                            <div class="card card-body">
                                                <div class="col-12">
                                                    <p class="text-center" id="CoorProyecto">
                                                        {{ $proyecto->PROY_UBICACION }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-xl-12 col-md-6 col-sm-6 mt-3">

                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-landmark"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Titular</h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TITU_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Titular</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $proyecto->TITU_NOMBRE_CORTO }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Nombre Corto</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TIPT_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Tipo entidad</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->RELT_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Relación con entidad</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0">
                                                        {{ $proyecto->TITU_DIRECCION }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Dirección</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TITU_NIT }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">NIT</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TITU_DUI }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">DUI</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->DEPA_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Departamento</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->MUNI_NOMBRE }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Municipio</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a> <i
                                                    class="text-center fas fa-mail-bulk"></i> </a></div>
                                        <div class="col-11">
                                            <h3 class="title">Notificación electrónica</h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TITD_NOMBRE }}
                                                        {{ $proyecto->TITD_APELLIDO }} </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Nombre completo</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->TITD_CORREO }}
                                                    </h4>
                                                </div>
                                                <div class="row my-0 py-0">
                                                    <p class="text-muted my-0 py-0">Email</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 ">
                                            <div class="my-1">
                                                <div class="row my-0 py-0 ">
                                                    <p>

                                                        @if (isset($proyecto->TITU_ID))
                                                            <form
                                                                action="{{ route('titulares.detalle', $proyecto->TITU_ID) }}"
                                                                class="detalle d-inline" method="POST">
                                                                @csrf @method('put')
                                                                <button type="submit"
                                                                    class="col-12 btn btn-outline-secondary">
                                                                    <i class="fas fa-stream"></i> &nbsp; Ver más detalles
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </p>
                                                    <div class="collapse" id="collapseContacto">
                                                        <div class="card card-body">
                                                            <div class="row">
                                                                <div class="col-1 d-flex justify-content-end"><a><i
                                                                            class="text-center fas fa-phone-alt"></i></a>
                                                                </div>
                                                                <div class="col-11">
                                                                    <h3 class="title">Contacto</h3>
                                                                </div>
                                                                <hr
                                                                    class="bg-dark border-2 border-top border-primary my-1">
                                                                <div class="col-sm-12 col-md-6">
                                                                    <div class="my-1">
                                                                        <div class="row my-0 py-0 ">
                                                                            <h4 class="font-weight-bold my-0 py-0">
                                                                                {{ $proyecto->TITD_TELEFONO }} </h4>
                                                                        </div>
                                                                        <div class="row my-0 py-0">
                                                                            <p class="text-muted my-0 py-0">Teléfono fijo
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12 col-md-6">
                                                                    <div class="my-1">
                                                                        <div class="row my-0 py-0 ">
                                                                            <h4 class="font-weight-bold my-0 py-0">
                                                                                {{ $proyecto->TITD_CELULAR }} </h4>
                                                                        </div>
                                                                        <div class="row my-0 py-0">
                                                                            <p class="text-muted my-0 py-0">Teléfono móvil
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-12">


                                    <label class="d-none" id="TecnicoDAlert">¿Estas seguro que quires eliminar el
                                        tecnico evaluador?</label>
                                    <label class="d-none" id="PrestadorDAlert">¿Estas seguro que quires eliminar al
                                        prestador?</label>
                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-users-cog"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Asignaciones <span class="badge bg-success heartBeat">Activas</span></h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        @csrf
                                        @if (in_array(11, Session::get('privilegios')))
                                            <button class="btn btn-primary" data-toggle='tooltip' title="Agregar"
                                                type="button"
                                                onclick="MakeRequestData('{{ route('tecnico-proyecto.crear', [$evaluacionActiva]) }}', '#modal-content', true, '#modal-used', 'POST')">
                                                Nuevo &nbsp; <i class="fas fa-plus"></i>
                                            </button>
                                        @endif
                                        @if (count($evaluaciones) == 0)
                                            <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                                        @else
                                            @if (in_array(16, Session::get('privilegios')))
                                                <div class="table-responsive">
                                                    <table class="table table-vcenter card-table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>PROCESO ASIGNADO</th>
                                                                <th>TECNICO</th>
                                                                <th>ASIGNACIÓN</th>
                                                                <th>FECHA ASIGNACIÓN</th>
                                                                <th>USUARIO ASIGNÓ</th>
                                                                @if(in_array(31,Session::get('privilegios')))
                                                                   <th>ELIMINAR</th>
                                                                @endif
                                                            </tr>
                                                        </thead>

                                                        <tbody id="table-body-preguntas">
                                                            @foreach ($evaluaciones as $key => $item)
                                                                <tr id="rowTecs{{ $item->TECP_ID }}">
                                                                    <td>{{ $item->CATE_NOMBRE }}</td>
                                                                    <td class="text-muted">{{ $item->TECN_ALIAS }}
                                                                    </td>
                                                                    <td class="text-muted">{{ $item->TIPA_NOMBRE }}
                                                                    </td>
                                                                    <td class="text-muted">
                                                                        {{ \Carbon\Carbon::parse($item->TECP_FECHAASIGNACION)->format('d/m/Y') }}
                                                                    </td>
                                                                    <td class="text-muted">{{ $item->USUA_NOMBRE }}
                                                                    </td>
                                                                    @if (in_array(31, Session::get('privilegios')))
                                                                        <td class="text-muted"><button
                                                                                class="btn btn-outline-danger"
                                                                                onclick="
                                                                            AppendDataRequest('{{ route('proyectos.detalle-delete-tecn') }}','post','','#rowTecs{{ $item->TECP_ID }}',1, 'NeedAsk/#TecnicoDAlert','Id/{{ $item->TECP_ID }}')"><i
                                                                                    class="fa fa-trash-alt"></i></button>
                                                                        </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        @endif
                                    </div>

                                  @if (in_array(43, Session::get('privilegios')))
                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-users-cog"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Asignaciones <span class="badge bg-secondary heartBeat">Inactivas</span></h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        @csrf
                                        @if (count($evaluacionesInactivas) == 0)
                                            <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                                        @else
                                                <div class="table-responsive">
                                                    <table class="table table-vcenter card-table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>PROCESO ASIGNADO</th>
                                                                <th>TECNICO</th>
                                                                <th>ASIGNACIÓN</th>
                                                                <th>FECHA ASIGNACIÓN</th>
                                                                <th>USUARIO ASIGNÓ</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody id="table-body-preguntas">
                                                            @foreach ($evaluacionesInactivas as $key => $item)
                                                                <tr id="rowTecs{{ $item->TECP_ID }}">
                                                                    <td>{{ $item->CATE_NOMBRE }}</td>
                                                                    <td class="text-muted">{{ $item->TECN_ALIAS }}</td>
                                                                    <td class="text-muted">{{ $item->TIPA_NOMBRE }}</td>
                                                                    <td class="text-muted">{{ \Carbon\Carbon::parse($item->TECP_FECHAASIGNACION)->format('d/m/Y') }}</td>
                                                                    <td class="text-muted">{{ $item->USUA_NOMBRE }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                        @endif
                                    </div>
                                  @endif
                                </div>

                                <style type="text/css">
                                    #global {
                                        height: 300px;
                                        overflow-y: scroll;
                                    }

                                </style>

                                {{-- Asignar Prestador --}}
                                <div class="col-12">
                                    <div class="row mb-4">
                                        <div class="col-1 d-flex justify-content-end"><a><i
                                                    class="text-center fas fa-users-cog"></i></a></div>
                                        <div class="col-11">
                                            <h3 class="title">Asignar Prestador</h3>
                                        </div>
                                        <hr class="bg-danger border-4 border-top border-primary my-1">
                                        @csrf
                                        @if (in_array(11, Session::get('privilegios')))
                                            <a onclick="abrirModal('{{ route('prestadores-proyecto.crear', [$evaluacionActiva]) }}', null, 'POST', '{{ $proyecto->PROY_ID }}','si')"
                                                class="btn btn-primary" data-toggle="tooltip" title="Agregar">Nuevo
                                                &nbsp;<i class="fas fa-plus"></i></a>
                                        @endif
                                        @if (count($items) == 0)
                                            <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                                        @else
                                            @if (in_array(16, Session::get('privilegios')))
                                                <div class="table-responsive" id="PrestadorDelete">
                                                    <table class="table table-vcenter card-table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>NOMBRE</th>
                                                                <th>NACIONALIDAD</th>
                                                                <th>FECHA INGRESO</th>
                                                                <th>ELIMINAR</th>
                                                                <th>CALIFICAR</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table-body-prestadores">
                                                            @foreach ($items as $item)
                                                                <tr id="Prestador{{ $item->ID_PRESTADOR }}">
                                                                    <td class="text-muted">{{ $item->NOMBRE }}</td>
                                                                    <td class="text-muted">{{ $item->NACIONALIDAD }}
                                                                    </td>
                                                                    <td class="text-muted">
                                                                        {{ \Carbon\Carbon::parse($item->FECHA_INGRESO)->format('d/m/Y') }}
                                                                    </td>
                                                                    <td class="text-muted">
                                                                        <button class="btn btn-outline-danger"
                                                                            onclick="AppendDataRequest('{{ route('proyectos.detalle-delete-prestador') }}','post','','#Prestador{{ $item->ID_PRESTADOR }}',1, 'NeedAsk/#PrestadorDAlert','IdPrestador/{{ $item->ID_PRESTADOR }}', 'IdProyecto/{{ $item->PROY_ID }}')"><i
                                                                                class="fa fa-trash-alt"></i></button>
                                                                    </td>
                                                                    <td class="text-muted">
                                                                        <button class="btn btn-outline-yellow"
                                                                            onclick="openModal('{{ route('prestador-calificacion.modal') }}', 'POST', 'IdPrestador/{{ $item->ID_PRESTADOR }}','Total/0','Accion/2','Contenedor/Prestador{{ $item->ID_PRESTADOR }}', 'IdPrestador/{{ $item->ID_PRESTADOR }}', 'IdProyecto/{{ $item->PROY_ID }}')"><i
                                                                                class="fa fa-star"></i></button>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    {{-- tabs --}}

                    @if (in_array(12, Session::get('privilegios')))
                        <div class="col-sm-12 col-md-12 col-md-12 col-xl-8">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-12">
                                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                                <li class="nav-item px-1" role="presentation">
                                                    <button class="nav-link active" id="pills-Seguimiento-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Seguimiento"
                                                        type="button" role="tab" aria-controls="pills-Seguimiento"
                                                        aria-selected="true">Seguimiento</button>
                                                </li>
                                                <li class="nav-item px-1" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-evaluacion-ambiental', [$proyecto->PROY_ID]) }}', 'contenidoEvaluacionAmbiental' )"
                                                        class="nav-link" id="pills-EvaluacionAmbiental-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-EvaluacionAmbiental"
                                                        type="button" role="tab" aria-controls="pills-EvaluacionAmbiental"
                                                        aria-selected="false">Evaluación Ambiental</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-observaciones', [$proyecto->PROY_ID]) }}', 'contenidoObservaciones' )"
                                                        class="nav-link" id="pills-Observaciones-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Observaciones"
                                                        type="button" role="tab" aria-controls="pills-Observaciones"
                                                        aria-selected="false">Observaciones</button>
                                                </li>
                                                <!--      <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="pills-Compensacion-tab" data-bs-toggle="pill" data-bs-target="#pills-Compensacion" type="button" role="tab" aria-controls="pills-Compensacion" aria-selected="false">Compensación</button>
                                                </li> -->
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-consulta-publica', [$proyecto->PROY_ID]) }}', 'contenidoConsultaPublica' )"
                                                        class="nav-link" id="pills-ConsultaPublica-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-ConsultaPublica"
                                                        type="button" role="tab" aria-controls="pills-ConsultaPublica"
                                                        aria-selected="false">Consulta pública</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-fianza', [$proyecto->PROY_ID]) }}', 'contenidoFianza' )"
                                                        class="nav-link" id="pills-Fianza-tab" data-bs-toggle="pill"
                                                        data-bs-target="#pills-Fianza" type="button" role="tab"
                                                        aria-controls="pills-Fianza" aria-selected="false">Fianza</button>
                                                </li>
                                                <!--   <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="pills-OpinionTecnica-tab" data-bs-toggle="pill" data-bs-target="#pills-OpinionTecnica" type="button" role="tab" aria-controls="pills-OpinionTecnica" aria-selected="false">Opinión técnica</button>
                                                </li>  -->
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="MakeRequestData('{{ route('proyectos.detalle-tab-resolucion', [$proyecto->PROY_ID]) }}', '#contenidoResolucion', true)"
                                                        class="nav-link" id="pills-Resolucion-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Resolucion"
                                                        type="button" role="tab" aria-controls="pills-Resolucion"
                                                        aria-selected="false">Resolución</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-modificacion', [$proyecto->PROY_ID]) }}', 'contenidoModificacion' )"
                                                        class="nav-link" id="pills-Modificacion-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Modificacion"
                                                        type="button" role="tab" aria-controls="pills-Modificacion"
                                                        aria-selected="false">Modificación</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-auditoria', [$proyecto->PROY_ID]) }}', 'contenidoAuditoria' )"
                                                        class="nav-link" id="pills-Auditoria-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Auditoria"
                                                        type="button" role="tab" aria-controls="pills-Auditoria"
                                                        aria-selected="false">Auditoria</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-documentos', [$proyecto->PROY_ID, $evaluacionActiva]) }}', 'contenidoDocumentos' )"
                                                        class="nav-link" id="pills-Documentos-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Documentos"
                                                        type="button" role="tab" aria-controls="pills-Documentos"
                                                        aria-selected="false">Documentos</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button
                                                        onclick="setDataTab( '{{ route('proyectos.detalle-tab-helpdesk', [$proyecto->PROY_ID]) }}', 'contenidoHelpDesk' )"
                                                        class="nav-link" id="pills-Helpdesk-tab"
                                                        data-bs-toggle="pill" data-bs-target="#pills-Helpdesk" type="button"
                                                        role="tab" aria-controls="pills-Helpdesk"
                                                        aria-selected="false">Helpdesk</button>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content" id="pills-tabContent">

                                            <hr class="bg-danger border-4 border-top border-primary my-0">

                                            {{-- Contenido de tab_seguimiento --}}
                                            <div class="tab-pane fade show active" id="pills-Seguimiento" role="tabpanel"
                                                aria-labelledby="pills-Seguimiento-tab">
                                                <div class="p-3">
                                                    @if (in_array(19, Session::get('privilegios')))
                                                        <a onclick="MakeRequestData('{{ route('proyecto-operaciones', [0]) }}', '#modal-content', true, '#modal-used')"
                                                            class="btn" data-toggle='tooltip'
                                                            title="Operaciones">Operaciones &nbsp; <i
                                                                class="fas fa-plus"></i></a>
                                                        <a onclick="MakeRequestData('{{ route('proyecto-operaciones', [1]) }}', '#modal-content', true, '#modal-used')"
                                                            class="btn" data-toggle='tooltip'
                                                            title="Comentarios">Comentarios &nbsp; <i
                                                                class="fas fa-plus"></i></a>
                                                    @endif


                                                    @if (in_array(45, Session::get('privilegios')))
                                                        <a onclick="MakeRequestData('{{ route('proyecto-operaciones', [2]) }}', '#bigmodal-content', true, '#bigmodal-used')"
                                                                class="btn btn-primary" data-toggle='tooltip'
                                                                title="Comentarios">Configuraciones &nbsp; <i
                                                                    class="fas fa-cogs"></i>
                                                        </a>
                                                    @endif
                                                    <div class="card shadow">

                                                        @foreach ($categorias as $key => $item)
                                                            <div>
                                                                <h2 class="accordion-header" id="heading-1">
                                                                    <button class="accordion-button " type="button"
                                                                        data-bs-toggle="collapse"
                                                                        data-target="#collapse-{{ $item->CATE_NOMBRE }}"
                                                                        aria-expanded="true">
                                                                        Análisis técnico {{ $item->CATE_NOMBRE }} &nbsp;
                                                                        @if ($item->EVAL_ACTIVO == 1 && $item->ESTG_ID != 3 && $item->EVAL_ACTIVO == 1 && $item->ESTG_ID != 9)
                                                                            <span class="badge bg-success heartBeat">Proceso activo</span>
                                                                        @elseif($item->EVAL_ACTIVO = 1 && $item->ESTG_ID == 3)
                                                                            <span class="badge bg-info">Activo-finalizado</span>
                                                                        @elseif($item->EVAL_ACTIVO != 1 && $item->ESTG_ID == 3)
                                                                            <span class="badge bg-secondary">Proceso finalizado</span>
                                                                        @elseif($item->EVAL_ACTIVO != 1 && $item->ESTG_ID == 9 || $item->EVAL_ACTIVO = 1 && $item->ESTG_ID == 9)
                                                                            <span class="badge bg-warning">Proceso caducado</span>
                                                                        @else
                                                                            <span class="badge bg-warning">Pendiente</span>
                                                                        @endif
                                                                    </button>
                                                                </h2>

                                                                <div class="collapse multi-collapse show" id="collapse-{{ $item->CATE_NOMBRE }}">
                                                                    <div class="card card-body">
                                                                        <div class="table-responsive">
                                                                            <table
                                                                                class="table table-vcenter card-table"
                                                                                id="tableSeguimientoProyecto">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Fecha</th>
                                                                                        <th>Actividad</th>
                                                                                        <th>Notas</th>
                                                                                        <th>Técnico</th>
                                                                                        <th>Adjunto</th>
                                                                                        @if (in_array(18, Session::get('privilegios')))
                                                                                          <th>Acciones</th>
                                                                                        @endif
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($historial as $key => $historia)
                                                                                        @if ($historia->CATE_NOMBRE == $item->CATE_NOMBRE)
                                                                                            <tr
                                                                                                id="HActividad-{{ $historia->HISA_ID }}">
                                                                                                <th
                                                                                                    class="text-muted">
                                                                                                    {{ \Carbon\Carbon::parse($historia->HISA_FECHAACTIVIDAD)->format('d/m/Y h:i a') }}
                                                                                                </th>
                                                                                                <th>{{ $historia->ACTI_NOMBRE }}
                                                                                                </th>
                                                                                                <th class="text-muted text-wrap"
                                                                                                    style="width: 300px;">
                                                                                                    {{ $historia->HISA_COMENTARIOS }}
                                                                                                </th>
                                                                                                <th>{{ $historia->TECN_ALIAS }}
                                                                                                </th>
                                                                                                <th class="text-muted">

                                                                                                    @if ($historia->HISA_DOCEXISTE==1)
                                                                                                        <a href="http://apps.marn.gob.sv/ViewDocPaMarn/newViewDoc.aspx?id={{$historia->HISA_ID-1000000}}&idproyecto={{$historia->EVAL_ID-1000000}}&cod={{$historia->HISA_CODIGO}}" target="_blank"  class="btn colorSea text-white">
                                                                                                            <i class="fas fa-eye"></i>
                                                                                                        </a>
                                                                                                    @endif
                                                                                                    @if ($historia->HISA_DOCDEPENDIENTE==1)
                                                                                                        <a href="http://apps.marn.gob.sv/ViewDocPaMarn/newViewDoc.aspx?id={{$historia->HISA_ID-1000000}}&idproyecto={{$historia->HISA_PROYDEPENDIENTE-1000000}}&cod={{$historia->HISA_CODIGO}}" target="_blank"  class="btn colorSea text-white">
                                                                                                            <i class="fas fa-eye"></i>
                                                                                                        </a>
                                                                                                    @endif
                                                                                                </th>
                                                                                                <th class="text-muted">
                                                                                                    @if (in_array(18, Session::get('privilegios')))
                                                                                                        <button class="btn btn-danger"
                                                                                                            onclick="MakeRequestData('{{route('eliminar-historial')}}', '', true, '', 'POST',
                                                                                                            1, '', true, false, ['NeedAsk/#DocumentAlert', 'IdHistorial/{{$historia->HISA_ID}}', 'IdEval/{{$historia->EVAL_ID}}'])">
                                                                                                            <i class="fa fa-trash-alt"></i>
                                                                                                        </button>
                                                                                                    @endif
                                                                                                </th>
                                                                                            </tr>
                                                                                            @php unset($historial[$key]); @endphp
                                                                                        @endif
                                                                                       @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-EvaluacionAmbiental" role="tabpanel"
                                                aria-labelledby="pills-EvaluacionAmbiental-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoEvaluacionAmbiental"></div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-Observaciones" role="tabpanel"
                                                aria-labelledby="pills-Observaciones-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoObservaciones"></div>
                                            </div>

                                            <div class="tab-pane fade" id="pills-Compensacion" role="tabpanel"
                                                aria-labelledby="pills-Compensacion-tab">4</div>

                                            <div class="tab-pane fade" id="pills-ConsultaPublica" role="tabpanel"
                                                aria-labelledby="pills-ConsultaPublica-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoConsultaPublica"></div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-Fianza" role="tabpanel"
                                                aria-labelledby="pills-Fianza-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoFianza"></div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-OpinionTecnica" role="tabpanel"
                                                aria-labelledby="pills-OpinionTecnica-tab">7</div>
                                            <div class="tab-pane fade" id="pills-Resolucion" role="tabpanel"
                                                aria-labelledby="pills-Resolucion-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoResolucion"></div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-Modificacion" role="tabpanel"
                                                aria-labelledby="pills-Modificacion-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoModificacion"></div>
                                            </div>

                                            <div class="tab-pane fade" id="pills-Auditoria" role="tabpanel"
                                                aria-labelledby="pills-Auditoria-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoAuditoria"></div>
                                            </div>

                                            <div class="tab-pane fade" id="pills-Documentos" role="tabpanel"
                                                aria-labelledby="pills-Documentos-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoDocumentos"></div>
                                            </div>

                                            <div class="tab-pane fade" id="pills-Helpdesk" role="tabpanel"
                                                aria-labelledby="pills-Helpdesk-tab">
                                                <div class="card px-4 py-3 mt-3" id="contenidoHelpDesk"></div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="alert alert-danger" role="alert">
        No tienes acceso a esta vista, porfavor consulta con el administrador del sistema.
      </div>
    @endif

    <x-modal>
        <x-slot name="mb_data"> loading...</x-slot>
    </x-modal>
@endsection
