@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'TÉCNICOS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de técnicos</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscar" id="buscar" class="form-control"
                                        placeholder="Buscar..."
                                        onkeyup="Buscador('{{ route('tecnicos.buscador') }}', '#TecnicoTable', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="MakeRequestData('{{ route('tecnicos.crear') }}', '#modal-content', true,
                        '#modal-used', 'POST', 2, '', false, false, ['Id/0', 'Total/0', 'Accion/6', 'Contenedor/#TecnicoTable'])"
                         class="btn btn-primary d-none d-sm-inline-block">
                            <i class="fas fa-plus"></i>
                            &nbsp;&nbsp;Nuevo
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <label class="d-none" id="TecnicoDAlert">¿Estas seguro que quires eliminar al técnico?</label>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TECNICO</th>
                        <th>SUPERVISOR<br>ASIGNADO</th>
                        <th>GRUPO<br>EVALUADOR</th>
                        <th>ABOGADO<br>AUTORIZADO</th>
                        <th>TIPO</th>
                        <th>CATEGORIA<br>SUPERVISOR</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="TecnicoTable" link="#TecnicoTable" class="contentPager">
                    @include('main.tecnicos.data-search')
                </tbody>
            </table>
        </div>
    </div>
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
