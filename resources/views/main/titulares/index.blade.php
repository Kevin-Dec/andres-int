@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'TITULARES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header">
            <h3 class="card-title">Visor de titulares</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div id="buscador">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text" name="buscar" id="buscar" class="form-control"
                                    placeholder="Buscar..."
                                    onkeyup="Buscador('{{ route('titulares.buscador') }}', '#titularList', this, event.keyCode)">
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
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>TITULAR</th>
                        <th>DIRECCIÓN</th>
                        <th>CREADO POR</th>
                        <th>ASIGNACION</th>
                        <th>FECHA DE<br>CREACIÓN</th>
                        <th>FECHA DE<br>ACTUALIZACIÓN</th>
                        <th>ESTADO</th>
                        <th>ORIGEN</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="titularList" link="#titularList" class="contentPager">
                    @include('main.titulares.data')
                </tbody>
            </table>
        </div>
    </div>
@endsection
