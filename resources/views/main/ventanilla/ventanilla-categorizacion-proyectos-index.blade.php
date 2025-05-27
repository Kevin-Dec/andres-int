@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VENTANILLA VERIFICACION PROYECTOS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<script>
    $('body').on('input', '#buscarVentanillaCategorizacionProyectos', function() {
        let urlBuscadorVentanillaProyectos = `{{route('buscar-ventanilla-categorizacion-proyectos')}}`;
        BuscadorGeneral(urlBuscadorVentanillaProyectos, '#TBodyProyectosCategorizacion', '#buscarVentanillaCategorizacionProyectos', 13);
    });
</script>
@endsection
@section('content')
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Lista de proyectos pendientes de verificación</h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div  id="buscadorCategorizacionProyectos">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text"  name="buscarVentanillaCategorizacionProyectos" id="buscarVentanillaCategorizacionProyectos" class="form-control" placeholder="Buscar...">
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
                        <th>TITULAR</th>
                        <th>MONTO</th>
                        <th>DISTRITO</th>
                        <th>ESTADO</th>
                        <th>ORIGEN</th>
                        <th>CATEGORIA</th>
                        <th>FECHA INGRESO</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="TBodyProyectosCategorizacion" class="contentPager" link="#TBodyProyectosCategorizacion">
                    @include('main.ventanilla.viewlistCategorizacionProyectos')
                </tbody>
            </table>

        </div>
    </div>
@endsection

