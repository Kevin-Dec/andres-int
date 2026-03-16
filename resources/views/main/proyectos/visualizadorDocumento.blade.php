@extends('layouts.template_log')

@section('content')
    <div class="col-xl-6 col-md-8 col-sm-12 m-auto p-3 mt-5">

        <div class="card-body rounded" style="background-color: white; border: 1px solid gray; box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);">

            <div class="text-center mb-2 p-3">
                
                <h1 class="mt-1 mb-4">Sistema de Evaluación Ambiental</h1>

                <!-- Contenedor flex para los iconos/logos -->
                <div class="d-flex justify-content-center align-items-center mb-4" style="gap: 30px;">
                    <!-- Icono de Check (Bootstrap Icon) -->
                    <i class="bi bi-check-circle-fill" style="font-size: 5rem; color: #28a745;" title="Verificado"></i>
                    
                    <!-- Logo del MARN desde la carpeta public/images -->
                    <img src="{{ asset('images/icono.PNG') }}" alt="Logo MARN" style="height: 80px; width: auto; object-fit: contain;">
                </div>

                <hr>

                <h3 class="mb-4 mt-4 text-secondary">Datos del proyecto</h3>

                <!-- Información del proyecto -->
                <div class="mb-3">
                    <label class="form-label"><strong>Nombre del proyecto: </strong> {{ $datosProyecto->PROY_NOMBRE }}</label>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Identificador: </strong> {{ $datosProyecto->PROY_INICIALIDENTIFICADOR }}{{ $datosProyecto->PROY_IDENTIFICADOR }}-{{ $datosProyecto->PROY_ANIOIDENTIFICADOR }}</label>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Titular: </strong> {{ $datosTitular->TITU_NOMBRE }}</label>
                </div>

                <!-- Lógica del Tipo de Respuesta / Documento -->
                @if (is_null($tipoRespuesta))
                    <div class="mb-3">
                        <label class="form-label"><strong>Documento: </strong> <span class="text-muted">Esperando emisión</span></label>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="form-label"><strong>Documento: </strong> {{ $tipoRespuesta->TIPR_RESPUESTA }}</label>
                    </div>
                @endif

                <!-- Lógica de la Fecha de Aprobación -->
                @if(is_null($datosEvaluacion->EVAL_FECHAAPROBACION))
                    <div class="mb-3">
                        <label class="form-label"><strong>Fecha de Emisión de documento: </strong> <span class="text-muted">Esperando emisión</span></label>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="form-label"><strong>Fecha de Emisión de documento: </strong> {{ $datosEvaluacion->EVAL_FECHAAPROBACION }}</label>
                    </div>
                @endif

                <!-- Botón de Acción -->
                <div class="mb-3 mt-4">
                    <a href="{{ $urlDocumento }}" target="_blank" class="btn colorSea text-white px-4 py-2">Ver documento</a>
                </div>

            </div>

        </div>

    </div>
@endsection