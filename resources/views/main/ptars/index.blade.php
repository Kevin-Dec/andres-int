@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'RESULTADOS PTARS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header">
            <h3 class="card-title">Visor de resultados ptars</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div id="buscadorptar">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text" name="buscarptar" id="buscarptar" class="form-control"
                                    placeholder="Buscar..."
                                    onkeyup="Buscador('{{ route('resultadosptar.buscador') }}', '#ptarList', this, event.keyCode)">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <a hidden class="btn btn-success export-info" url="{{route('resultadosptars.excel')}}" href="" target="_blank">
                        <i class="fas fa-file-pdf"></i> &nbsp; Exportar a Excel
                    </a>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>TITULAR</th>
                        <th>NOMBRE PLANTA</th>
                        <th>TIPO DE PLANTA</th>
                        <th>DIRECCIÓN</th>
                        <th>IDENTIFICADOR</th>
                        <th>FECHA MUESTREO</th>
                        <th>NOMBRE REPORTA</th>
                        <th>EMAIL</th>
                        <th>TELEFONO</th>
                        <th>OBSERVACIONES</th>
                        <th>RESULTADO<br>ADJUNTO</th>
                    </tr>
                </thead>
                <tbody id="ptarList" link="#ptarList" class="contentPager">
                   @include('main.ptars.data')
                </tbody>
            </table>
        </div>
    </div>
@endsection
