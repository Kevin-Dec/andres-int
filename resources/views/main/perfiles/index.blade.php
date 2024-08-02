@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PERFILES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <label for="" id="DeleteProfile" class="d-none" hidden>¿Esta seguro de eliminar este perfil?</label>

            <h3 class="card-title">Visor de perfiles</h3>
            <div class="ms-auto text-muted">
                <div class="d-flex">
                    <div  id="buscador">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text" name="buscar" id="buscar" class="form-control"
                                    placeholder="Buscar..."
                                    onkeyup="Buscador('{{ route('perfiles.buscador') }}', '#bodyPerfilesTable', this, event.keyCode)">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <a  class="btn btn-primary d-none d-sm-inline-block" id="nuevo"
                    onclick="MakeRequestData('{{route('perfiles.editar')}}', '#modal-content', true, '#modal-used', 'POST',
                    2, '', false, false, ['Id/0','Total/0','Accion/2','Contenedor/#bodyPerfilesTable'])">
                        <i class="fas fa-plus"></i>
                        &nbsp;&nbsp;Nuevo
                    </a>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>TIPO</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="bodyPerfilesTable" class="contentPager" link="#bodyPerfilesTable">
                    @include('main.perfiles.data-search')
                </tbody>
            </table>
        </div>
    </div>
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
