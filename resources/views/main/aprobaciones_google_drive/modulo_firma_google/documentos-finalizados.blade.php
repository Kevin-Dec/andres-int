@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'DOCUMENTOS FINALIZADOS')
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

    $('body').on('input', '#buscarDocumentoFinalizado', function() {
        let urlBuscarNotificar = `{{ route('google.documentosFinalizados-buscador') }}`;
        BuscadorGeneral(urlBuscarNotificar, '#documentosFinalizar', '#buscarDocumentoFinalizado', 13);
    });

</script>

@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detalleAprobacion"></div>
    <div class="card-header">
        <h3 class="card-title"><strong style="color:#232e3c">FINALIZADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-success heartBeat">{{$documentosFinalizadosTotal}}</span></h2></h3>&nbsp;&nbsp;&nbsp;
        <h3 class="card-title"><strong style="color:#232e3c">OBSERVADOS ==></strong><h2 class="font-weight-bold my-0 py-0"><span class="badge bg-warning heartBeat">{{$documentosObservadosTotal}}</span></h2></h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorAprobacion">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarDocumentoFinalizado" id="buscarDocumentoFinalizado" class="form-control item-busqueda-documentoFinalizado"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('google.documentosFinalizados-buscador')}}', '#documentosFinalizar', this, event.keyCode)">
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
                    <th>COMENTARIOS CREACION</th>
                    <th>FECHA CREACIÓN</th>
                    <th>USUARIO_CREACION</th>
                    <th>COMENTARIO REVISIÓN</th>
                    <th>FECHA FINALIZACIÓN</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>

                </tr>

            </thead>
            <tbody id="documentosFinalizar" class="contentPagerProgramacion" link="#documentosFinalizar" >
               @include('main.aprobaciones_google_drive.modulo_firma_google.documentos-finalizados-data')
            </tbody>
        </table>
    </div>
</div>

@endsection






