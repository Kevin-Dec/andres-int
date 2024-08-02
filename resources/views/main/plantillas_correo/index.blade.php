@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PLANTILLAS DE CORREO')
@section("scripts")
<script src="//cdn.ckeditor.com/4.16.1/full/ckeditor.js"></script>
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de plantillas de correo</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscar" id="buscar" class="form-control"
                                    placeholder="Buscar..." onkeyup="Buscador('{{ route('plantillas.buscador') }}', '#bodyMails', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button onclick="MakeRequestData('{{route('plantillas.modal')}}', '#modal-content', true,
                            '#modal-used', 'POST', 2, '', false, true, ['Id/0','Contenedor/#bodyMails'])"
                         class="btn btn-primary d-none d-sm-inline-block" id="nuevo">
                            <i class="fas fa-plus"></i>
                            &nbsp;&nbsp;Nuevo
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
                        <th>ASUNTO</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="bodyMails" link="#bodyMails" class="contentPager">
                    @include('main.plantillas_correo.data')
                </tbody>
            </table>
        </div>
    </div>
@endsection
