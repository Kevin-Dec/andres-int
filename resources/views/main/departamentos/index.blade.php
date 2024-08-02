@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'DEPARTAMENTOS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de departamentos</h3>
            <div class="ms-auto text-muted">
                <div class="d-flex">
                    <div  id="buscador">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text" name="buscar" id="buscar" class="form-control"
                                    placeholder="Buscar..."
                                    onkeyup="Buscador('{{ route('departamentos.buscador') }}', '#DepTable', this, event.keyCode)">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <button type="button"
                    onclick="MakeRequestData('{{route('departamentos.crear')}}', '#modal-content', true, '#modal-used', 'POST',
                    2, '', false, false, ['Id/0','Total/0','Accion/2','Contenedor/#DepTable'])"
                    class="btn btn-primary d-none d-sm-inline-block">
                        <i class="fas fa-plus"></i>
                        &nbsp;&nbsp;Nuevo
                    </button>
                </div>
            </div>
        </div>
        <label class="d-none" id="DepartamentoDAlert">¿Estas seguro que quires eliminar el departamento?</label>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>PAÍS</th>
                        <th>REGIÓN</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="DepTable" class="contentPager" link="#DepTable">
                    @include('main.departamentos.data-search')
                </tbody>
            </table>
        </div>
    </div>
@endsection
