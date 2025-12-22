@extends('layouts.template')

@section('pretittle', 'Administración')
@section('tittle', 'Módulo de Aguas Residuales (DSH)')

@section('content')
<div class="container-xl">
    
    {{-- MENÚ PRINCIPAL DE OPCIONES --}}
    <div class="row row-cards mb-4">
        
        {{-- OPCIÓN 1: Inventario PTAR --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.ptar.index') }}" class="card card-link card-link-pop text-decoration-none">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-azure-lt">
                            <i class="fas fa-industry fs-2"></i>
                        </span>
                    </div>
                    <h3 class="card-title mb-1">Inventario de PTAR</h3>
                    <div class="text-muted">Consulte el registro de todas las plantas activas e históricas.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 2: Validación Programación --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.programacion.index') }}" class="card card-link card-link-pop text-decoration-none">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-warning-lt">
                            <i class="fas fa-calendar-alt fs-2"></i>
                        </span>
                        @if($stats['pendientes'] > 0)
                            <span class="badge bg-red badge-notification">{{ $stats['pendientes'] }}</span>
                        @endif
                    </div>
                    <h3 class="card-title mb-1">Validar Programación</h3>
                    <div class="text-muted">Revise y apruebe las planificaciones anuales enviadas.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 3: Validación de Análisis --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.analisis.index') }}" class="card card-link card-link-pop text-decoration-none">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-success-lt">
                            <i class="fas fa-flask fs-2"></i>
                        </span>
                    </div>
                    <h3 class="card-title mb-1">Validar Análisis</h3>
                    <div class="text-muted">Verifique los resultados de laboratorio reportados.</div>
                </div>
            </a>
        </div>

        {{-- OPCIÓN 4: Catálogos --}}
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.dsh.catalogos.index') }}" class="card card-link card-link-pop text-decoration-none">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="avatar avatar-xl rounded bg-purple-lt">
                            <i class="fas fa-list-alt fs-2"></i>
                        </span>
                    </div>
                    <h3 class="card-title mb-1">Catálogos</h3>
                    <div class="text-muted">Gestione laboratorios, parámetros y unidades de medida.</div>
                </div>
            </a>
        </div>

    </div>

    {{-- ESTADÍSTICAS RÁPIDAS (Resumen) --}}
    <div class="row row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Resumen Operativo</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-2">
                            <div class="text-uppercase text-muted font-weight-bold">PTARs Activas</div>
                            <div class="h1">{{ $stats['ptars_activas'] }}</div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-uppercase text-muted font-weight-bold">Programaciones Pendientes</div>
                            <div class="h1 text-warning">{{ $stats['pendientes'] }}</div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-uppercase text-muted font-weight-bold">Programaciones Aprobadas</div>
                            <div class="h1 text-success">{{ $stats['aprobados'] }}</div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-uppercase text-muted font-weight-bold">Devoluciones (Observados)</div>
                            <div class="h1 text-danger">{{ $stats['observados'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection