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
        <div class="col-lg-7 d-flex flex-column" style="height: 80vh;">
            <div class="card h-100">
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
        <div class="col-lg-5 overflow-auto" style="height: 80vh;">
            
            {{-- 1. INFORMACIÓN GEOGRÁFICA (VALIDACIÓN DE UBICACIÓN) --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title text-muted"><i class="fas fa-map-marker-alt me-2"></i> Ubicación Registrada</h4>
                </div>
                <div class="card-body small">
                    @php
                        // CORRECCIÓN DE RELACIÓN: Usamos 'distrito' en lugar de 'distritoRel'
                        $distrito = $programacion->ptar->distrito; 
                        $muni     = $distrito ? $distrito->municipio : null;
                        $depto    = $muni ? $muni->departamento : null;
                    @endphp
                    <div class="row">
                        <div class="col-4"><strong>Depto:</strong> <br> {{ $depto->DEPA_NOMBRE ?? '---' }}</div>
                        <div class="col-4"><strong>Municipio:</strong> <br> {{ $muni->MUNI_NOMBRE ?? '---' }}</div>
                        <div class="col-4"><strong>Distrito:</strong> <br> {{ $distrito->DIST_NOMBRE ?? '---' }}</div>
                    </div>
                </div>
            </div>

            {{-- 2. ASISTENTE DE CUMPLIMIENTO (DIAGNÓSTICO AUTOMÁTICO) --}}
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title"><i class="fas fa-robot me-2"></i> Diagnóstico del Sistema</h3>
                </div>
                <div class="card-body">
                    @if(isset($diagnostico['alertas']) && count($diagnostico['alertas']) > 0)
                        <div class="alert alert-important alert-danger alert-dismissible" role="alert">
                            <div class="d-flex">
                                <div><i class="fas fa-exclamation-circle fa-2x me-2"></i></div>
                                <div>Se han detectado posibles incumplimientos normativos.</div>
                            </div>
                        </div>

                        <div class="list-group list-group-flush">
                            @foreach($diagnostico['alertas'] as $alerta)
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="badge bg-{{ $alerta['tipo'] }} me-2">
                                            {{ $alerta['tipo'] == 'danger' ? 'CRÍTICO' : 'ADVERTENCIA' }}
                                        </span>
                                        <strong>{{ $alerta['titulo'] }}</strong>
                                    </div>
                                    <div class="text-muted small">
                                        {{ $alerta['mensaje'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3 text-success">
                            <i class="fas fa-check-circle fa-3x mb-2"></i>
                            <p class="m-0 font-weight-bold">Cumplimiento Normativo Aparentemente Correcto</p>
                            <small class="text-muted">El sistema no detectó discrepancias en frecuencia o parámetros básicos.</small>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 3. JUSTIFICACIONES DEL USUARIO --}}
            @if($programacion->justificacion_usuario)
            <div class="card mb-3 border-warning">
                <div class="card-header bg-warning-lt">
                    <h3 class="card-title text-warning-dark">Nota del Usuario / Justificación</h3>
                </div>
                <div class="card-body bg-warning-lt text-dark" style="font-style: italic;">
                    <i class="fas fa-quote-left me-2 opacity-50"></i>
                    {{ $programacion->justificacion_usuario }}
                    <i class="fas fa-quote-right ms-2 opacity-50"></i>
                </div>
            </div>
            @endif

            {{-- 4. FORMULARIO DE DICTAMEN --}}
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-gavel me-2"></i> Dictamen Técnico</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.dsh.revision.update', $programacion->id_programacion) }}" method="POST" id="formDictamen">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label required">Observaciones Técnicas / Resolutivas</label>
                            <textarea name="observaciones" 
                                      class="form-control @error('observaciones') is-invalid @enderror" 
                                      rows="5" 
                                      placeholder="Fundamente su decisión técnica aquí. Este texto será visible para el usuario..."
                            >{{ old('observaciones') }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-hint">Si aprueba con condiciones, especifíquelas claramente aquí.</small>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <button type="submit" name="accion" value="OBSERVAR" class="btn btn-danger w-100">
                                    <i class="fas fa-reply me-2"></i> Observar (Devolver)
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalAprobar">
                                    <i class="fas fa-check-double me-2"></i> Aprobar
                                </button>
                            </div>
                        </div>

                        {{-- MODAL DE CONFIRMACIÓN PARA APROBAR --}}
                        <div class="modal modal-blur fade" id="modalAprobar" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="modal-title">¿Confirmar Aprobación?</div>
                                        <div class="text-muted">Al aprobar, se generará el cronograma oficial vinculante para el año {{ $programacion->anio }}. Esta acción notificará al titular.</div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" name="accion" value="APROBAR" class="btn btn-success">Sí, Aprobar Definitivamente</button>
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