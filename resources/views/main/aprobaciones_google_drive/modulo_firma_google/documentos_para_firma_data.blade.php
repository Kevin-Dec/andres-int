<div class="table-responsive">
    <table class="table card-table table-vcenter">
        <thead>
            <tr>
                <th>Documento y Solicitante</th>
                <th>Tipo y Tiempo en Bandeja</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documentosAFirmarList as $doc)
                <tr>
                    {{-- 1. Columna Principal: Documento, Solicitante y Comentarios --}}
                    <td>
                        <div class="document-main-cell">
                            {{-- Nombre del Documento --}}
                            <span>Solicitado por: <strong>{{ $doc->USUA_NOMBRE }}</strong></span>
                            <div class="document-name" title="{{ $doc->NOMBRE_DOCUMENTO }}">
                                {{ $doc->NOMBRE_DOCUMENTO }}
                            </div>
                            
                            {{-- Metadatos: Solicitante y Comentarios --}}
                            <div class="document-meta">
                                @if($doc->COMENTARIOS)
                                    
                                    <a href="#" class="document-comment view-full-text"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#text-viewer-modal" 
                                       data-title="Comentarios de la Solicitud #{{ $doc->ID_SOLICITUD_FIRMA }}" 
                                       data-content="{{ $doc->COMENTARIOS }}">
                                        <i class="fas fa-comment-dots"></i>
                                        <span class="document-comment-full">{{ $doc->COMENTARIOS }}</span>
                                    </a>
                                @endif
                                
                            </div>
                        </div>
                    </td>
                    
                    {{-- 2. Columna de Contexto: Tipo y Tiempo --}}
                    <td>
                        <div class="context-cell">
                            <div><span class="badge">{{ $doc->TIPO_DOCUMENTO }}</span></div>
                            <div class="time-ago">
                                <i class="fas fa-clock"></i>
                                {{ \Carbon\Carbon::parse($doc->FECHA_ASIGNACION)->diffForHumans() }}
                            </div>
                        </div>
                    </td>

                    {{-- 3. Columna: Acciones --}}
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            {{-- Botón principal para Firmar --}}
                            <a href="{{ route('google.firmarDocFec', ['solicitudFirmaId' => $doc->ID_SOLICITUD_FIRMA, 'asignacion' => $doc->ID_ASIGNACION]) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-signature me-2"></i>Firmar
                            </a>

                            {{-- Botones de icono para acciones secundarias --}}
                            <a href="{{ $doc->DOCUMENTO_URL }}" target="_blank" class="btn btn-outline-secondary" 
                               data-bs-toggle="tooltip" data-bs-placement="top" title="Ver documento">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger" 
                                    onclick="MakeRequestData('{{route('google.rechazoFirmaModal',['asignacion'=> $doc->ID_ASIGNACION])}}', '#modal-content', true, '#modal-used')"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Rechazar Firma">
                                <i class="fas fa-thumbs-down"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-4">No tienes documentos pendientes de firma.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pie de la tabla (Paginación) --}}
<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-muted">Mostrando <span>{{ $documentosAFirmarList->firstItem() ?? 0 }}</span> a <span>{{ $documentosAFirmarList->lastItem() ?? 0 }}</span> de <span>{{ $documentosAFirmarList->total() }}</span> registros</p>
    <div class="ms-auto">{{ $documentosAFirmarList->links() }}</div>
</div>