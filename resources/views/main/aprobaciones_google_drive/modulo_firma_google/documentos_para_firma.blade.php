@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'Documentos a firmar')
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

    $('body').on('change', '.item-busqueda-pendientesFirma', function() {

        let urlBuscarDocumentoFirma = `{{ route('google.docsAFirmar-buscador') }}/${$('#tipoDocumentoBuscar').val()}`;
        Buscador(urlBuscarDocumentoFirma, '#pendientesFirmaList', '#buscarPendientesDeFirma', 13);

    });

</script>




@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detallePendientesFirma"></div>
    <div class="card-header">
        <h3 class="card-title"><strong style="color:#232e3c">PENDIENTES DE FIRMA ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-secondary heartBeat">{{$totalPendientesFirma}}</span></h2></h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorPendientesFirma">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarPendientesDeFirma" id="buscarPendientesDeFirma" class="form-control item-busqueda-pendientesFirma"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('google.docsAFirmar-buscador')}}', '#pendientesFirmaList', this, event.keyCode)">
                            <span class="input-icon-addon">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <button hidden class="btn colorSea text-white" onclick="MakeRequestData('{{route('google.solicitudFirma-modal')}}', '#bigmodal-content', true, '#bigmodal-used')">Nueva solicitud</button>&nbsp&nbsp
                <a hidden href="{{ route('google.firmarDocFec') }}" class="btn colorSea text-white" >Firmar documento</a>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="data-table-aprobacion">
            <thead>
                <tr>
                    <th>NOMBRE DOCUMENTO</th>
                    <th>TIPO DOCUMENTO</th>
                    <th>COMENTARIOS</th>
                    <th>FECHA_ASIGNACIÓN</th>
                    <th>TIEMPO TRANSCURRIDO<th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                    <td></td>
                    <td>
                        <select name="tipoDocumentoBuscar" id="tipoDocumentoBuscar" class="form-control item-busqueda-pendientesFirma">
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
                </tr>

            </thead>
            <tbody id="pendientesFirmaList" class="contentPagerProgramacion" link="#pendientesFirmaList" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_data')
            </tbody>
        </table>
    </div>
</div>

@endsection
