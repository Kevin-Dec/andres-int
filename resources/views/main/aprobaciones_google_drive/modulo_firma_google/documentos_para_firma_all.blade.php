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

    $('body').on('change', '.item-busqueda-pendientesFirmaAll', function() {

        let urlBuscarDocumentoFirma = `{{ route('google.docsAFirmarAll-buscador') }}/${$('#tipoDocumentoBuscar').val()}/${$('#usuarioAsig').val()}`;
        Buscador(urlBuscarDocumentoFirma, '#pendientesFirmaListAll', '#buscarPendientesDeFirmaAll', 13);

    });

</script>




@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detallePendientesFirma"></div>
    <div class="card-header">
        <h3 class="card-title">Todos los documentos asignados pendientes </h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorPendientesFirmaAll">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarPendientesDeFirmaAll" id="buscarPendientesDeFirmaAll" class="form-control item-busqueda-pendientesFirmaAll"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('google.docsAFirmarAll-buscador')}}', '#pendientesFirmaListAll', this, event.keyCode)">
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
                    <th>USUARIO</th>
                    <th>COMENTARIOS</th>
                    <th>FECHA_ASIGNACIÓN</th>
                    <th>TIEMPO TRANSCURRIDO<th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                    <td></td>
                    <td>
                        <select name="tipoDocumentoBuscar" id="tipoDocumentoBuscar" class="form-control item-busqueda-pendientesFirmaAll">
                            <option value="0" selected>Todos</option>
                            @foreach ($tiposDocumentos as $tipo )
                                <option value="{{$tipo->ID_TIPO_DOCUMENTO_GOOGLE}}">{{$tipo->TIPO_DOCUMENTO}}</option>
                            @endforeach

                        </select>
                    </td>
                    <td>
                        <select name="usuarioAsig" id="usuarioAsig" class="form-control item-busqueda-pendientesFirmaAll">
                            <option value="0" selected>Todos</option>
                            @foreach ($usuariosAsignados as $usuario )
                                <option value="{{$usuario->USUA_ID}}">{{$usuario->USUA_NOMBRE}}</option>
                            @endforeach

                        </select>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>

            </thead>
            <tbody id="pendientesFirmaListAll" class="contentPagerProgramacion" link="#pendientesFirmaListAll" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.documentos_para_firma_all_data')
            </tbody>
        </table>
    </div>
</div>

@endsection
