@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'CONSULTA DE SEGUIMIENTO SEA ACCESS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de accesos SEA</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <form action="{{ route('sea_access.buscador') }}" class="buscar" method="GET">
                                <div class="me-3">
                                    <div class="d-flex justify-content-between">
                                        <input type="text"  name="buscar" id="buscar" class="form-control justify-content-start" placeholder="Buscar...">
                                        <button class="btn justify-content-end" onclick="AppendDataRequest('{{route('sea_access.buscador')}}}', 'POST', '', 'BTableAccess', tipoItem, ...parameters)">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>DGA</th>
                        <th>PROYECTO</th>
                        <th>TITULAR</th>
                        <th>DEPARTAMENTO<br>MUNICIPIO</th>
                        <th>MARGINADO A</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="BTableAccess">
                    
                </tbody>
            </table>
        </div>
    </div>
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
