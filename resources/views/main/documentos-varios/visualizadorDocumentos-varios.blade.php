@extends('layouts.template_log')

@section('content')
    <div class="col-xl-6 col-md-8 col-sm-12 m-auto p-3 mt-5">

        <div class="card-body rounded" style="background-color: white; border: 1px solid gray; box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);">

            <div class="text-center mb-2">
                <h1 class="mt-1 mb-4">Sistema de Evaluación Ambiental</h1>

                <div class="d-flex justify-content-center align-items-center mb-4" style="gap: 30px;">
                    
                    <!-- Icono de Check (Bootstrap Icon) -->
                    <i class="bi bi-check-circle-fill" style="font-size: 6rem; color: #28a745;" title="Verificado"></i>
                    
                    <!-- Logo del MARN desde tu carpeta public/images -->
                    <img src="{{ asset('images/icono.PNG') }}" alt="Logo MARN" style="height: 100px; width: auto; object-fit: contain;">

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Este documento ha sido generado en el Ministerio de Medio Ambiente y Recursos Naturales (MARN).
                    </label>
                </div>

                <div class="mb-3 mt-4">
                    <a href="{{ $urlDocumento }}" target="_blank" class="btn colorSea text-white px-4 py-2">
                        Ver documento
                    </a>
                </div>

            </div>

        </div>

    </div>
@endsection