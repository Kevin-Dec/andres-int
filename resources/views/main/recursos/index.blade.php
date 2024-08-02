@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'RECURSOS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de recuros</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <form action="{{ route('recursos.buscador') }}" class="buscar" method="GET">
                                <div class="me-3">
                                    <div class="input-icon">
                                        <input type="text"  name="buscar" id="buscar" class="form-control" placeholder="Buscar...">
                                        <span class="input-icon-addon">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <a href="{{ route('recursos.crear') }}" class="btn btn-primary d-none d-sm-inline-block" id="nuevo">
                            <i class="fas fa-plus"></i>
                            &nbsp;&nbsp;Nuevo
                        </a>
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
                        <th>MODULO</th>
                        <th>MODELO</th>
                        <th>URL</th>
                        <th>TIPO</th>
                        <th>UBICACION</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @include('main.recursos.data')
                </tbody>
            </table>
        </div>
    </div>
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
