<div class="table-responsive">
    <table class="table table-vcenter card-table table-hover table-sm">
        <thead>
            <tr>
                <th class="w-1">No.</th>
                <th>Parámetro</th>
                <th>Tipo</th>
                <th>Unidad</th>
                <th>Fuente de Obligación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parametros as $param)
            <tr>
                <td class="text-muted">{{ $loop->iteration }}</td>
                <td class="fw-bold">{{ $param->nombre }}</td>
                <td>
                    <span class="badge bg-secondary-lt">{{ $param->tipo }}</span>
                </td>
                <td>{{ $param->unidad->simbolo ?? '-' }}</td>
                <td>
                    @foreach($param->getAttribute('razones') as $razon)
                        @if(str_contains($razon, 'Base'))
                            <span class="badge badge-outline text-blue border-blue py-1">{{ $razon }}</span>
                        @elseif(str_contains($razon, 'Sector'))
                            <span class="badge badge-outline text-purple border-purple py-1">{{ $razon }}</span>
                        @elseif(str_contains($razon, 'Reúso'))
                            <span class="badge badge-outline text-green border-green py-1">{{ $razon }}</span>
                        @endif
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>