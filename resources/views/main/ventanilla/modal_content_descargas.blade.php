@if($documentos->isEmpty())
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        No hay documentos aprobados (Estado 5) disponibles para descargar.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Fecha Aprobación</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($documentos as $doc)
                    <tr>
                        <td>{{ $doc->NOMBRE }}</td>
                        <td>
                            @if($doc->TIPO_ORIGEN == '1')
                                <span class="badge bg-blue-lt">Técnico</span>
                            @else
                                <span class="badge bg-purple-lt">Legal</span>
                            @endif
                        </td>
                        <td class="text-muted small">
                            {{ date('d/m/Y', strtotime($doc->FECHA_CARGA)) }}
                        </td>
                        <td class="text-center">
                            
                            {{-- LÓGICA DE BOTÓN ACTUALIZADA --}}
                            @if($doc->URL_VISUALIZAR != '#' && $doc->URL_VISUALIZAR != 'javascript:void(0);')
                                <a href="{{ $doc->URL_VISUALIZAR }}" 
                                   class="btn btn-outline-primary btn-sm btn-icon" 
                                   target="_blank"
                                   title="Descargar PDF">
                                    <i class="fas fa-cloud-download-alt"></i>
                                </a>
                            @else
                                <button class="btn btn-outline-secondary btn-sm btn-icon" 
                                        disabled 
                                        title="Archivo no disponible en nube">
                                    <i class="fas fa-ban"></i>
                                </button>
                            @endif

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif