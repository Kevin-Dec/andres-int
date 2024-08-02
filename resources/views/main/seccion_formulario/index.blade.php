@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'SECCIONES DE PREGUNTAS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf

        <label for="" hidden class="d-none" id="SeccionDAlert">¿Esta seguro que quiere eliminar esta sección?</label>

        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Visor de secciones de preguntas</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscar" id="buscar" class="form-control"
                                        placeholder="Buscar..."
                                        onkeyup="Buscador('{{ route('seccion_formulario.buscador') }}', '#bodySectionTable', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button onclick="MakeRequestData('{{ route('seccion_formulario.modal') }}', '#modal-content', true, '#modal-used', 'POST',
                        2, '', false, false, ['Id/0', 'Total/0','Contenedor/#bodySectionTable'])"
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
                        <th>ORDEN</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="bodySectionTable" link="#bodySectionTable" class="contentPager">
                    @include('main.seccion_formulario.data-search')
                </tbody>
            </table>
        </div>
    </div>
@endsection
