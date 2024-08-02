@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PRESTADORES DE SERVICIOS AMBIENTALES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de prestadores</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscar" id="buscar" class="form-control" placeholder="Buscar..."
                                    onkeyup="Buscador('{{ route('prestadores.buscador') }}', '#tablePrestadores', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-outline-success" onclick="openModal('{{route('prestadores.form')}}','POST', '','Id/0','Contenedor/#tablePrestadores' )"
                        type="button">
                            <i class="fa fa-plus"></i> &nbsp; Nuevo
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>GRADO ACADEMICO</th>
                        <th>Nº DOCUMENTO</th>
                        <th>TELÉFONO</th>
                        <th>EMAIL</th>
                        <th>FECHA INGRESO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="contentPager" id="tablePrestadores" link="#tablePrestadores">
                    @include('main.prestadores_servicios.data')
                </tbody>
            </table>
            <br>

        </div>
    </div>
@endsection
