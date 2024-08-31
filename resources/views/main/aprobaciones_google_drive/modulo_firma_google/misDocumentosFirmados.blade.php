@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'MIS DOCUMENTOS FIRMADOS')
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


         $('body').on('change', '.item-busqueda-misfirmados', function() {

            let urlBuscarMisFirmados = `{{ route('misFirmados.buscador') }}/${$('#tipoDocumentoSolicitudMisFirmas').val()}`;
            Buscador(urlBuscarMisFirmados, '#misDocumentosFirmadosList', '#buscarMisFirmados', 13);

        });

        $('body').on('input', '#buscarMisFirmados', function() {

            let urlBuscarMisFirmados = `{{ route('misFirmados.buscador') }}/${$('#tipoDocumentoSolicitudMisFirmas').val()}`;
            BuscadorGeneral(urlBuscarMisFirmados, '#misDocumentosFirmadosList', '#buscarMisFirmados', 13);

        });

</script>

@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detalleAprobacion"></div>
    <div class="card-header">
        <h3 class="card-title"><strong style="color:#232e3c">MI TOTAL DE FIRMAS ELECTRÓNICAS UTILIZADAS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-success heartBeat">{{$totalFirmados}}</span></h2></h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorAprobacion">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarMisFirmados" id="buscarMisFirmados" class="form-control item-busqueda-misfirmados"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('misFirmados.buscador')}}', '#misDocumentosFirmadosList', this, event.keyCode)">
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
        <table class="table card-table table-vcenter text-nowrap" id="data-table-aprobacion">
            <thead>
                <tr>
                    <th>DOCUMENTO</th>
                    <th>TIPO DOCUMENTO</th>
                    <th>FECHA ASIGNACION</th>
                    <th>FECHA FIRMADO</th>
                    <th>PROCESO</th>
                    <th>ESTADO</th>
                    <th>COMENTARIO FINALIZACION VENTANILLA</th>
                    <th>FEHCHA FINALIZACION VENTANILLA</th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                    <td></td>
                    <td>
                        <select name="tipoDocumentoSolicitudMisFirmas" id="tipoDocumentoSolicitudMisFirmas" class="form-control item-busqueda-misfirmados">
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
                <tr>

            </thead>
            <tbody id="misDocumentosFirmadosList" class="contentPagerProgramacion" link="#misDocumentosFirmadosList" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.misDocumentosFirmadosData')
            </tbody>
        </table>
    </div>
</div>

@endsection






