@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'CARPETAS DRIVE')
@section("scripts")
   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
   <script src="https://documentos-varios.s3.amazonaws.com/sea/jquery.qrcode.min.js"></script>
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
@section('content')

<div class="col-12">
        @csrf
        <div class="card">
            <div id="#detalle"></div>
            <div class="card-header">
                <h3 class="card-title">Visor de carpetas asignadas</h3>
                <div class="ms-auto text-muted">

                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscar" id="buscar" class="form-control"   placeholder="Buscar..."
                                    onkeyup="">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>


                            </div>
                        </div>
                        <button hidden class="btn colorSea text-white" onclick="">Boton</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="DivCarpetasDrive">

            @include('main.aprobaciones_google_drive.data')
        </div>
</div>
@endsection


