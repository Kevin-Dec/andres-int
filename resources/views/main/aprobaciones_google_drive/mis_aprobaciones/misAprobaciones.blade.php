@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'APROBACIONES')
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

    $('body').on('change', '.item-busqueda-aprobacion', function() {

         let respuesta = $(this).val();

            if(respuesta == '' ||  $('#FECHA_SOLICITUD').val() == ''){
                $('#fecha-dato-solicitud').val(0);
            }else{
                $('#fecha-dato-solicitud').val($('#FECHA_SOLICITUD').val());
            }


            if(respuesta == '' ||  $('#FECHA_REVISION').val() == ''){
                $('#fecha-dato-revision').val(0);
            }else{
                $('#fecha-dato-revision').val($('#FECHA_REVISION').val());
            }

        let urlBuscarProgramacion = `{{ route('aprobacion.buscador') }}/${$('#tipoAprobacion').val()}/${$('#usuario').val()}/${$('#fecha-dato-solicitud').val()}/${$('#fecha-dato-revision').val()}/${$('#estadoAprobacion').val()}`;
        Buscador(urlBuscarProgramacion, '#aprobacionList', '#buscarAprobacion', 13);

    });

</script>

@endsection
@section('content')

<div class="col-12">
    @csrf
    <div class="card">
    <div id="#detalleAprobacion"></div>
    <div class="card-header">
        <h3 class="card-title">Listado de aprobaciones</h3>
        <div class="ms-auto text-muted">

            <div class="d-flex">
                <div id="buscadorAprobacion">
                    <div class="me-3">
                        <div class="input-icon">
                            <input type="text" name="buscarAprobacion" id="buscarAprobacion" class="form-control item-busqueda-aprobacion"
                                placeholder="Buscar..."
                                onkeyup="Buscador('{{route('aprobacion.buscador')}}', '#aprobacionList', this, event.keyCode)">
                            <span class="input-icon-addon">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <button hidden onclick="programacion()"  class="btn btn-success export-info">
                    <i class="fas fa-file-pdf"></i> &nbsp; Exportar a Excel
                </button>
            </div>
        </div>
    </div>

    <input type="hidden" id="fecha-dato-solicitud" hidden>
    <input type="hidden" id="fecha-dato-revision" hidden>

    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="data-table-aprobacion">
            <thead>
                <tr>
                    <th>TIPO_APROBACION</th>
                    <th>ARCHIVO</th>
                    <th>TECNICO SOLICITÓ</th>
                    <th>FECHA_SOLICITUD</th>
                    <th>FECHA_RESPUESTA</th>
                    <th>COMENTARIOS SOLICITUD</th>
                    <th>RESPUESTA</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>

                </tr>

                <tr>
                   <td>
                        <select name="" id="tipoAprobacion" class="form-control item-busqueda-aprobacion">
                            <option value="0" selected>Todos</option>
                            @foreach ($tipoAprobacion as $tipoApro )
                                <option value="{{$tipoApro->ID_TIPO_APROBACION}}">{{$tipoApro->TIPO}}</option>
                            @endforeach

                        </select>
                   </td>

                   <td></td>

                   <td>
                        <select name="" id="usuario" class="form-control item-busqueda-aprobacion selectBusqueda">
                            <option value="0" selected>Todos</option>
                            @foreach ($usuarios as $usuario )
                                <option value="{{$usuario->USUA_ID}}">{{$usuario->USUA_NOMBRE}}</option>
                            @endforeach

                        </select>
                    </td>

                   <td>
                        <input type="date" name="" class="form-control item-busqueda-programacion" id="FECHA_SOLICITUD">
                   </td>

                   <td>
                       <input type="date" name="" class="form-control item-busqueda-programacion" id="FECHA_REVISION">
                   </td>

                   <td></td>
                   <td></td>

                   <td>
                       <select name="" id="estadoAprobacion" class="form-control item-busqueda-aprobacion">
                            <option value="0" selected>Todos</option>
                            @foreach ($estadoAprobacion as $estadoAprob )
                                <option value="{{$estadoAprob->ID_ESTADO_APROBACION}}">{{$estadoAprob->ESTADO}}</option>
                            @endforeach

                        </select>
                   </td>


                   <td></td>
                </tr>

            </thead>
            <tbody id="aprobacionList" class="contentPagerProgramacion" link="#aprobacionList" >
               @include('main.aprobaciones_google_drive.mis_aprobaciones.misAprobaciones-data')
            </tbody>
        </table>
    </div>
</div>

@endsection


