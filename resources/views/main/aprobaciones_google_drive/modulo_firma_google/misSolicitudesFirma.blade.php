@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'MIS SOLICITUDES DE FIRMA')
@section("scripts")
   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   <script type="text/javascript">
    $(document).ready(function() {
        $('.selectBusqueda').select2({


        });
    });

</script>

<script>
    $('body').on('change', '.item-busqueda-solicitudFirma', function() {

        let urlBuscarDocumentoFirmaAll = `{{ route('solicitud.buscador') }}/${$('#tipoDocumentoSolicitud').val()}`;
        Buscador(urlBuscarDocumentoFirmaAll, '#solicitudesFirmaList', '#buscarSolicitudesFirma', 13);

    });

    $('body').on('input', '#buscarSolicitudesFirma', function() {

        let urlBuscarDocumentoFirmaAll = `{{ route('solicitud.buscador') }}/${$('#tipoDocumentoSolicitud').val()}`;
        BuscadorGeneral(urlBuscarDocumentoFirmaAll, '#solicitudesFirmaList', '#buscarSolicitudesFirma', 13);

    });

</script>

@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detalleSolicitudFirma"></div>
    <div class="card-header">
        <h3 class="card-title"><strong style="color:#232e3c">TOTAL SOLICITUDES ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary heartBeat">{{$totalTodas}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">FINALIZADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-success heartBeat">{{$totalFinalizados}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">OBSERVADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-warning heartBeat">{{$totalObservados}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">ABORTADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-danger heartBeat">{{$totalAbortados}}</span></h2></h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorSolicitudFirma">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarSolicitudesFirma" id="buscarSolicitudesFirma" class="form-control item-busqueda-solicitudFirma"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('solicitud.buscador')}}', '#solicitudesFirmaList', this, event.keyCode)">
                            <span class="input-icon-addon">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <button class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.solicitudFirma-modal')}}', '#bigmodal-content', true, '#bigmodal-used')">Nueva solicitud</button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="data-table-solicitudFirma">
            <thead>
                <tr>
                    <th>DOCUMENTO</th>
                    <th>TIPO DOCUMENTO</th>
                    <th>COMENTARIOS</th>
                    <th>FECHA CREACIÓN</th>
                    <th>COMPLETADO</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                    <td></td>
                    <td>
                        <select name="tipoDocumentoSolicitud" id="tipoDocumentoSolicitud" class="form-control item-busqueda-solicitudFirma">
                            <option value="0" selected>Todos</option>
                            @foreach ($tiposDocumentos as $tipo )
                                <option value="{{$tipo->ID_TIPO_DOCUMENTO_GOOGLE}}">{{$tipo->TIPO_DOCUMENTO}}</option>
                            @endforeach

                        </select>

                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                <tr>

            </thead>
            <tbody id="solicitudesFirmaList" class="contentPagerProgramacion" link="#solicitudesFirmaList" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.misSolicitudesFirmaData')
            </tbody>
        </table>
    </div>
</div>

@endsection








