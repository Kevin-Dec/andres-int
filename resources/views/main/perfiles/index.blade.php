@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PERFILES')

{{-- SECCIÓN DE CONTENIDO --}}
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
            <div class="card-header">
                <label for="" id="DeleteProfile" class="d-none" hidden>¿Esta seguro de eliminar este perfil?</label>

                <h3 class="card-title">Visor de perfiles</h3>
                <div class="ms-auto text-muted">
                    <div class="d-flex">
                        <div id="buscador">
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

                        <a class="btn btn-primary d-none d-sm-inline-block" id="nuevo"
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
    </div>

    {{-- Componente Modal --}}
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection

{{-- SECCIÓN DE SCRIPTS --}}
@section("scripts")
    {{-- 1. Estilos y Scripts de Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- 2. Tu script principal (index.js) --}}
    {{-- Asegúrate que en layouts/template.blade.php jQuery se cargue ANTES de @yield('scripts') --}}
    <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>

    {{-- 3. Script para forzar el funcionamiento del Acordeón en Modales (AJAX) --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
            // Delegación de eventos con JS Nativo (No depende de $)
            document.body.addEventListener('click', function(event) {
                
                // Buscamos si el elemento clickeado (o uno de sus padres) es el botón del acordeón
                var trigger = event.target.closest('[data-bs-toggle="collapse"]');
                
                if (trigger) {
                    // Prevenimos comportamiento por defecto para evitar saltos o conflictos
                    event.preventDefault(); 
                    event.stopPropagation();

                    // Obtenemos el ID del div que se debe abrir (ej: #ItemView-42)
                    var targetId = trigger.getAttribute('data-bs-target');
                    var targetEl = document.querySelector(targetId);

                    // Si existe el elemento y Bootstrap está cargado
                    if (targetEl && window.bootstrap) {
                        // Obtenemos la instancia existente o creamos una nueva
                        var bsCollapse = bootstrap.Collapse.getOrCreateInstance(targetEl, {
                            toggle: false
                        });
                        
                        // Alternamos el estado (abrir/cerrar)
                        bsCollapse.toggle();
                    } else {
                        console.error("Bootstrap 5 no detectado o elemento destino no existe: " + targetId);
                    }
                }
            });
        });
    </script>
@endsection