@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'TODAS LAS SOLICITUDES')
@section("scripts")
   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
   <script src="https://documentos-varios.s3.amazonaws.com/sea/jquery.qrcode.min.js"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


   <script type="text/javascript">
    $(document).ready(function() {
        $('.selectBusqueda').select2({


        });
    });

</script>

<script>
    $('body').on('change', '.item-busqueda-documentoAll', function() {
        let urlBuscarDocumentoFirmaAll = `{{ route('solicitudesFirma.buscadorAll') }}/${$('#tipoDocumentoAllBuscar').val()}`;
        Buscador(urlBuscarDocumentoFirmaAll, '#solicitudesAllBuscar', '#buscarDocumentoAll', 13);
    });


    $('body').on('input', '#buscarDocumentoAll', function() {
        let urlBuscarMisFirmados = `{{ route('solicitudesFirma.buscadorAll') }}/${$('#tipoDocumentoAllBuscar').val()}`;
        BuscadorGeneral(urlBuscarMisFirmados, '#solicitudesAllBuscar', '#buscarDocumentoAll', 13);
    });

</script>

@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detalleSolicitudes"></div>
    <div class="card-header">
        <h3 class="card-title"><strong style="color:#232e3c">TOTAL SOLICITUDES ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary heartBeat">{{$totalTodas}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">FINALIZADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-success heartBeat">{{$totalFinalizados}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">OBSERVADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-warning heartBeat">{{$totalObservados}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">ABORTADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-danger heartBeat">{{$totalAbortados}}</span></h2></h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorSolicitudesAll">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarDocumentoAll" id="buscarDocumentoAll" class="form-control item-busqueda-documentoAll"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('solicitudesFirma.buscadorAll')}}', '#solicitudesAllBuscar', this, event.keyCode)">
                            <span class="input-icon-addon">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="data-table-solicitudesAll">
            <thead>
                <tr>
                    <th>IDENTIFICADOR SOLICITUD</th>
                    <th>DOCUMENTO</th>
                    <th>TIPO DOCUMENTO</th>
                    <th>COMENTARIOS CREACION</th>
                    <th>FECHA CREACIÓN</th>
                    <th>USUARIO_CREACION</th>
                    <th>COMPLETADO</th>
                    <th style=" font-weight: bold;background-color: #eeeeee ">COMENTARIO REVISIÓN</th>
                    <th style=" font-weight: bold;background-color: #eeeeee ">FECHA FINALIZACIÓN</th>
                    <th style=" font-weight: bold;background-color: #eeeeee ">ESTADO</th>
                    <th style=" font-weight: bold;background-color: #eeeeee ">REVISÓ</th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                    <td></td>
                    <td></td>
                    <td>
                        <select name="tipoDocumentoAllBuscar" id="tipoDocumentoAllBuscar" class="form-control item-busqueda-documentoAll">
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
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>

            </thead>
            <tbody id="solicitudesAllBuscar" class="contentPagerProgramacion" link="#solicitudesAllBuscar" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.solicitudesFirmaAllData')
            </tbody>
        </table>
    </div>
</div>

@endsection
