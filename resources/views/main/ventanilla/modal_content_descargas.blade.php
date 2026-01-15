@if($documentos->isEmpty())
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        No hay documentos aprobados (Estado 5) disponibles para descargar en este proyecto.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Fecha Aprobación / Carga</th>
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
                            {{-- Reutilizamos tu función showDocument existente --}}
                            <a href="{{ route('show.document', ['identificador' => $doc->ID, 'tipo' => $doc->TIPO_ORIGEN]) }}" 
                               class="btn btn-outline-primary btn-sm btn-icon" 
                               target="_blank"
                               title="Descargar">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif