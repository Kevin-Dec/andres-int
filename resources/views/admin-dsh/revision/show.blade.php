@extends('layouts.template')

@section('pretittle', 'Mesa de Control DSH')
@section('tittle', 'Revisión y Dictamen Técnico')

@section('content')
<div class="container-fluid">
    
    {{-- BARRA SUPERIOR DE INFORMACIÓN RÁPIDA --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-azure-lt">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <strong>PTAR:</strong> {{ $programacion->ptar->nombre_ptar }} 
                            <span class="badge bg-white text-primary ms-2">{{ $programacion->ptar->codigo_dsh }}</span>
                        </div>
                        <div>
                            <strong>Año:</strong> {{ $programacion->anio }}
                            <span class="mx-2">|</span>
                            <strong>Caudal:</strong> {{ $programacion->caudal_operativo }} m³/d
                        </div>
                        <div>
                             Estado Actual: 
                             <span class="badge bg-{{ $programacion->estado == 'ENVIADO' ? 'warning' : ($programacion->estado == 'APROBADO' ? 'success' : 'danger') }}">
                                {{ $programacion->estado }}
                             </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        {{-- PANEL IZQUIERDO: VISUALIZADOR DEL DOCUMENTO (PDF) --}}
        <div class="col-lg-7 d-flex flex-column" style="height: 85vh;">
            <div class="card h-100 shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-pdf text-red me-2"></i> Documento de Cronograma
                    </h3>
                    <div class="card-actions">
                        {{-- Botón para abrir PDF en pestaña nueva --}}
                        <a href="{{ route('admin.dsh.revision.pdf', $programacion->id_programacion) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-external-link-alt"></i> Pantalla Completa
                        </a>
                    </div>
                </div>
                <div class="card-body p-0 h-100">
                    {{-- IFRAME QUE CARGA EL PDF GENERADO --}}
                    <iframe src="{{ route('admin.dsh.revision.pdf', $programacion->id_programacion) }}" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            </div>
        </div>

        {{-- PANEL DERECHO: HERRAMIENTAS DE DECISIÓN --}}
        <div class="col-lg-5 overflow-auto" style="height: 85vh;">
            
            {{-- 1. INFORMACIÓN GEOGRÁFICA --}}
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-light py-2">
                    <h4 class="card-title text-muted m-0 small text-uppercase"><i class="fas fa-map-marker-alt me-2"></i> Ubicación Registrada</h4>
                </div>
                <div class="card-body small p-2">
                    @php
                        // Ajusta 'distrito' o 'distritoRel' según tu modelo interno
                        $distrito = $programacion->ptar->distrito ?? $programacion->ptar->distritoRel; 
                        $muni     = $distrito ? $distrito->municipio : null;
                        $depto    = $muni ? $muni->departamento : null;
                    @endphp
                    <div class="row g-1">
                        <div class="col-4"><strong>Depto:</strong> <br> {{ $depto->DEPA_NOMBRE ?? '---' }}</div>
                        <div class="col-4"><strong>Municipio:</strong> <br> {{ $muni->MUNI_NOMBRE ?? '---' }}</div>
                        <div class="col-4"><strong>Distrito:</strong> <br> {{ $distrito->DIST_NOMBRE ?? '---' }}</div>
                    </div>
                </div>
            </div>

            {{-- 2. DIAGNÓSTICO AUTOMÁTICO (Del Service) --}}
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-dark text-white py-2">
                    <h3 class="card-title m-0"><i class="fas fa-robot me-2"></i> Diagnóstico del Sistema</h3>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0 border-bottom text-center bg-light">
                        <div class="col-6 border-end p-2">
                            <div class="small text-muted text-uppercase fw-bold">Meta Agua</div>
                            <div class="h3 m-0 {{ ($diagnostico['cumple_agua'] ?? false) ? 'text-success' : 'text-danger' }}">
                                {{ $diagnostico['real_agua'] ?? 0 }} / {{ $diagnostico['meta_agua'] ?? 0 }}
                            </div>
                        </div>
                        

                        <!-- CAMBIO AQUÍ: Columna derecha del diagnóstico -->
<div class="col-6 p-2">
    <div class="small text-muted text-uppercase fw-bold">Meta Lodos</div>
    
    {{-- Lógica condicional: Si hay meta, muestra números y color. Si es 0, muestra N/A --}}
    @if(($diagnostico['meta_lodos'] ?? 0) > 0)
        <div class="h3 m-0 {{ ($diagnostico['cumple_lodos'] ?? false) ? 'text-success' : 'text-danger' }}">
            {{ $diagnostico['real_lodos'] ?? 0 }} / {{ $diagnostico['meta_lodos'] }}
        </div>
    @else
        <div class="h3 m-0 text-secondary">
            N/A
        </div>
    @endif
</div>


                    </div>
                </div>
            </div>

            {{-- 3. BLOQUE DE INCONSISTENCIAS Y JUSTIFICACIONES (NUEVO) --}}
            @if(isset($inconsistencias) && $inconsistencias->count() > 0)
                <div class="card mb-3 border-warning shadow-sm">
                    <div class="card-header bg-warning text-dark py-2">
                        <h3 class="card-title m-0" style="font-size: 1rem;">
                            <i class="fas fa-exclamation-triangle me-2"></i> Justificaciones del Usuario
                        </h3>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="alert alert-light m-0 border-0 border-bottom text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            El usuario forzó el envío aceptando los siguientes incumplimientos:
                        </div>

                        <div class="accordion accordion-flush" id="accordionJustificaciones">
                            @foreach($inconsistencias as $index => $inc)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $index }}">
                                        <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="false">
                                            <div class="d-flex flex-column text-start">
                                                <span class="badge bg-danger mb-1" style="width: fit-content;">Regla no cumplida</span>
                                                <small class="text-dark fw-bold">{{ Str::limit($inc->descripcion_error, 50) }}</small>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#accordionJustificaciones">
                                        <div class="accordion-body bg-azure-lt p-3">
                                            
                                            {{-- JUSTIFICACIÓN --}}
                                            <label class="form-label small text-uppercase fw-bold text-primary mb-1">Justificación Técnica Declarada:</label>
                                            <div class="p-2 bg-white border rounded mb-2" style="font-style: italic; color: #333;">
                                                "{{ $inc->justificacion_usuario }}"
                                            </div>

                                            {{-- DETALLE DEL ERROR Y NORMATIVA --}}
                                            <div class="small text-muted mb-2">
                                                <strong>Detalle del Error:</strong> {{ $inc->descripcion_error }}
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mt-2 border-top pt-2">
                                                <small class="text-muted">Ref. Normativa:</small>
                                                <span class="badge bg-secondary text-white">{{ $inc->normativa_referencia }}</span>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                {{-- SI NO HAY INCONSISTENCIAS --}}
                <div class="card mb-3 border-success shadow-sm">
                    <div class="card-body py-2 text-center text-success">
                        <i class="fas fa-check-circle me-2"></i> Programación conforme a reglas del sistema.
                    </div>
                </div>
            @endif

            {{-- 4. FORMULARIO DE DICTAMEN --}}
            <div class="card shadow-lg border-primary">
                <div class="card-header bg-primary text-white py-2">
                    <h3 class="card-title m-0"><i class="fas fa-gavel me-2"></i> Dictamen Técnico</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.dsh.revision.update', $programacion->id_programacion) }}" method="POST" id="formDictamen">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label required fw-bold">Observaciones Técnicas / Resolutivas</label>
                            <textarea name="observaciones" 
                                      class="form-control @error('observaciones') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="Fundamente su decisión técnica aquí. Este texto será visible para el usuario..."
                            >{{ old('observaciones') }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-hint text-muted">Mínimo 10 caracteres.</small>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <button type="submit" name="accion" value="OBSERVAR" class="btn btn-outline-danger w-100 fw-bold">
                                    <i class="fas fa-reply me-2"></i> Observar
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-success w-100 fw-bold" data-bs-toggle="modal" data-bs-target="#modalAprobar">
                                    <i class="fas fa-check-double me-2"></i> Aprobar
                                </button>
                            </div>
                        </div>

                        {{-- MODAL DE CONFIRMACIÓN PARA APROBAR --}}
                        <div class="modal modal-blur fade" id="modalAprobar" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">Confirmar Aprobación</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-3">
                                            <i class="fas fa-file-signature fa-3x text-success"></i>
                                        </div>
                                        <p class="text-muted text-center">
                                            Al aprobar, se generará el <strong>Cronograma Oficial {{ $programacion->anio }}</strong> y se notificará al titular. <br><br>
                                            ¿Está seguro de que esta programación cumple con el RTS?
                                        </p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" name="accion" value="APROBAR" class="btn btn-success">Sí, Aprobar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection