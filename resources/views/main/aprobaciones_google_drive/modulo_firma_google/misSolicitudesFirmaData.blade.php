{{-- Este es el contenido que se recarga con cada petición AJAX --}}

<div class="table-responsive">
    <table class="table card-table table-vcenter">
        <thead>
            <tr>
                <th>ID / Fecha</th>
                <th>Documento y Comentarios</th>
                <th>Tipo y Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($solicitudesFirma as $solicitud)
                <tr>
                    {{-- 1. COLUMNA: ID Y FECHAS --}}
                    <td>
                        <div class="id-dates-cell">
                            <div class="solicitud-id">#{{ $solicitud->ID_SOLICITUD_FIRMA }}</div>
                            <div class="date-item">{{ \Carbon\Carbon::parse($solicitud->FECHA_CREACION)->isoFormat('D MMM, YYYY') }}</div>
                        </div>
                    </td>

                    {{-- 2. COLUMNA: DOCUMENTO Y COMENTARIOS --}}
                    <td>
                        <div class="document-details-cell">
                            <div class="document-name" title="{{ $solicitud->NOMBRE_DOCUMENTO }}">
                                {{ $solicitud->NOMBRE_DOCUMENTO }}
                            </div>
                            @if($solicitud->COMENTARIOS)
                                <a href="#" class="document-comment view-full-text"
                                   data-bs-toggle="modal" data-bs-target="#text-viewer-modal"
                                   data-title="Comentarios de la Solicitud #{{ $solicitud->ID_SOLICITUD_FIRMA }}"
                                   data-content="{{ $solicitud->COMENTARIOS }}">
                                    {{ $solicitud->COMENTARIOS }}
                                </a>
                            @endif
                        </div>
                    </td>

                    {{-- ================================================= --}}
                    {{-- ▼▼▼ 3. COLUMNA DE ESTADO - VERSIÓN FINAL CORREGIDA ▼▼▼ --}}
                    {{-- ================================================= --}}
                    <td>
                        @php
                            $statusClass = ''; $statusText = '';
                            if ($solicitud->PROCESO_FINALIZADO == '1') { $statusClass = 'badge-status-success'; $statusText = 'Finalizado'; }
                            elseif ($solicitud->PROCESO_FINALIZADO === '0') { $statusClass = 'badge-status-observed'; $statusText = 'Observado'; }
                            elseif ($solicitud->PROCESO_FINALIZADO == '2') { $statusClass = 'badge-status-aborted'; $statusText = 'Abortado'; }
                            else { $statusClass = 'badge-status-in-progress'; $statusText = 'En Proceso'; }
                        @endphp
                        <div class="type-status-panel">
                            {{-- Línea 1: Tipo de Documento --}}
                            <div class="status-badge badge-type">{{ $solicitud->TIPO_DOCUMENTO }}</div>

                            {{-- Línea 2: Badge de Estado con Color --}}
                            <div class="status-badge {{ $statusClass }}">{{ $statusText }}</div>
                            
                            {{-- Línea 3: Progreso de Firmas --}}
                            @if($solicitud->VALIDADO == 1)
                                <div class="progress-info">
                                    <i class="fas fa-users"></i> {{ $solicitud->FIRMANTES_COMPLETADOS }}/{{ $solicitud->TOTAL_FIRMANTES }}
                                </div>
                            @endif

                            {{-- Línea 4: Tiempo Relativo --}}
                            <div class="time-ago">
                                <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($solicitud->FECHA_CREACION)->diffForHumans() }}
                            </div>
                        </div>
                    </td>

                    {{-- 4. COLUMNA: ACCIONES --}}
                    <td class="text-center">
    <div class="btn-group" role="group">
        
        {{-- Lógica condicional para el botón principal --}}
        @php
            // Deshabilitar si el proceso ya está validado, finalizado, observado o abortado.
            $isDisabled = in_array($solicitud->PROCESO_FINALIZADO, ['0', '1', '2']) || $solicitud->VALIDADO == 1;
        @endphp

        {{-- 1. Botón principal para "Asignar Firmantes" --}}
        <button type="button" 
                class="btn btn-primary" {{-- Botón primario y de tamaño normal --}}
                onclick="MakeRequestData('{{ route('google.asignacionesFirmaFec', ['solicitudFirmaId' => $solicitud->ID_SOLICITUD_FIRMA]) }}', '#bigmodal-content', true, '#bigmodal-used')" 
                @if($isDisabled) 
                    disabled 
                    title="El proceso de firma ya ha iniciado o finalizado. No se pueden asignar más firmantes."
                @else
                    title="Asignar firmantes al documento"
                @endif
                data-bs-toggle="tooltip" 
                data-bs-placement="top">
            
            <i class="fas fa-users-cog me-2"></i>
        </button>

        {{-- 2. Botón secundario para "Ver Documento" --}}
        
            <a href="{{ $solicitud->DOCUMENTO_URL }}" 
               target="_blank" 
               class="btn btn-outline-secondary" {{-- Botón de solo ícono --}}
               data-bs-toggle="tooltip" 
               data-bs-placement="top" 
               title="Ver documento original">
                <i class="fas fa-eye"></i>
            </a>
        

    </div>
</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4">No se encontraron registros.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pie de la tabla --}}
<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-muted">Mostrando <span>{{ $solicitudesFirma->firstItem() ?? 0 }}</span> a <span>{{ $solicitudesFirma->lastItem() ?? 0 }}</span> de <span>{{ $solicitudesFirma->total() }}</span> registros</p>
    <div class="ms-auto">{{ $solicitudesFirma->links() }}</div>
</div>