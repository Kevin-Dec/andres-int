@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VENTANILLA VIRTUAL')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<script>
    $('body').on('input', '#buscarVentanilla', function() {
        let urlBuscadorVentanilla = `{{route('buscar-ventanilla')}}`;
        BuscadorGeneral(urlBuscadorVentanilla, '#TBodyProyectos', '#buscarVentanilla', 13);
    });
</script>
@endsection
@section('content')
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Lista de documentos pendientes</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscarVentanilla" id="buscarVentanilla" class="form-control" placeholder="Buscar...">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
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
                        <th>IDENTIFICADOR</th>
                        <th>NOMBRE PROYECTO</th>
                        <th>FECHA</th>
                        <th>EVALUANDO</th>
                        <th>NOTAS</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="TBodyProyectos" class="contentPager" link="#TBodyProyectos">
                    @include('main.ventanilla.viewlist2')
                </tbody>
            </table>

        </div>
    </div>
@endsection
