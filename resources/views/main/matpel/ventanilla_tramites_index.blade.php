@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VENTANILLA DE VERIFICACION TRAMITES MATERIALES PELIGROSOS')

@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<script>
    $('body').on('input', '#buscarVentanillaTramiteMatpel', function() {
        let urlBuscadorVentanillaMatpel = `{{route('buscar-ventanilla-tramites-matpel')}}`;
        BuscadorGeneral(urlBuscadorVentanillaMatpel, '#TBodyTramitesMatpel', '#buscarVentanillaTramiteMatpel', 13);
    });
</script>
@endsection

@section('content')
    @csrf
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h3 class="card-title text-primary fw-bold">
                <i class="fas fa-list-alt me-2"></i> Lista de tramites materiales peligrosos pendientes de verificación
            </h3>
            <div class="ms-auto text-muted">
                 <div class="col-auto ms-auto d-print-none">
                    <div class="d-flex">
                        <div id="buscadorTramitesMatpel">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscarVentanillaTramiteMatpel" id="buscarVentanillaTramiteMatpel" class="form-control" placeholder="Buscar por titular, numero interno o ID...">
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

        <div class="card-body p-0">
            <div class="table-responsive">
                {{-- AGREGADO: table-layout: fixed para respetar los anchos --}}
                <table class="table table-hover table-striped align-middle mb-0" id="data-table" style="width: 100%; table-layout: fixed;">
                    
                    {{-- ENCABEZADO CORREGIDO (5 COLUMNAS) --}}
                    <thead class="bg-light text-secondary">
                        <tr>
                            {{-- 1. IDENTIFICADOR --}}
                            <th scope="col" style="width: 15%;" class="fw-bold text-uppercase small ps-3">
                                IDENTIFICADOR
                            </th>

                            {{-- 2. FECHA --}}
                            <th scope="col" style="width: 15%;" class="fw-bold text-uppercase small ps-3">
                                FECHA INGRESO
                            </th>

                            {{-- 3. NOMBRE PROYECTO (Incluye Origen/Categoría) --}}
                            <th scope="col" style="width: 25%;" class="fw-bold text-uppercase small">
                                INFORMACIÓN DEL TRAMITE
                            </th>

                            {{-- 4. TITULAR --}}
                            <th scope="col" style="width: 20%;" class="fw-bold text-uppercase small">
                                TITULAR
                            </th>

                            {{-- 5. ESTADO --}}
                            <th scope="col" style="width: 15%; text-align: center;" class="fw-bold text-uppercase small">
                                ESTADO
                            </th>

                            {{-- 6. ACCIONES --}}
                            <th scope="col" style="width: 10%; text-align: center;" class="fw-bold text-uppercase small">
                                ACCIONES
                            </th>
                        </tr>
                    </thead>

                    <tbody id="TBodyTramitesMatpel" class="contentPager" link="#TBodyTramitesMatpel">
                        @include('main.matpel.viewListTramitesMatpel')
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection