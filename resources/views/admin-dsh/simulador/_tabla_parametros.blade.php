<div class="table-responsive">
    <table class="table table-vcenter card-table table-hover table-sm">
        <thead>
            <tr>
                <th class="w-1 text-muted">No.</th>
                <th class="text-muted">Parámetro</th>
                <th class="text-muted">Tipo</th>
                <th class="text-muted">Unidad</th>
                <th class="text-muted">Límite Legal</th>
                <th class="text-muted">Fuente de Obligación</th>
                <th class="w-1"></th> {{-- NUEVA COLUMNA PARA EL BOTÓN --}}
            </tr>
        </thead>
        <tbody>
            @foreach($parametros as $param)
            <tr>
                <td class="text-muted">{{ $loop->iteration }}</td>
                <td class="fw-bold text-dark">{{ $param->nombre }}</td>
                <td>
                    <span class="badge bg-secondary-lt">{{ $param->tipo }}</span>
                </td>
                <td class="text-muted">{{ $param->unidad->simbolo ?? '-' }}</td>
                
                <td>
                    {!! $param->limite_html ?? '<span class="badge bg-light text-muted" title="No hay un límite legal aplicable para este tipo de planta">N/A</span>' !!}
                </td>

                <td>
                    @foreach($param->getAttribute('razones') as $razon)
                        @if(str_contains($razon, 'Base'))
                            <span class="badge badge-outline text-blue border-blue py-1 mb-1">{{ $razon }}</span>
                        @elseif(str_contains($razon, 'Sector'))
                            <span class="badge badge-outline text-purple border-purple py-1 mb-1">{{ $razon }}</span>
                        @elseif(str_contains($razon, 'Reúso'))
                            <span class="badge badge-outline text-green border-green py-1 mb-1">{{ $razon }}</span>
                        @else
                            <span class="badge badge-outline text-secondary border-secondary py-1 mb-1">{{ $razon }}</span>
                        @endif
                    @endforeach
                </td>

                {{-- NUEVO BOTÓN DE CONFIGURACIÓN DIRECTA --}}
                <td class="text-end">
                    <a href="{{ route('admin.dsh.catalogos.parametros', ['busqueda' => $param->nombre]) }}" 
                       target="_blank" 
                       class="btn btn-icon btn-ghost-secondary btn-sm" 
                       title="Configurar reglas de este parámetro" 
                       data-bs-toggle="tooltip">
                        <i class="fas fa-cog"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>