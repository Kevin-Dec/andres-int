@foreach($proyectos as $proyecto)
    <tr id="ProyectoCat-Item{{$proyecto->ID_TRAMITE}}">

        {{-- 1. IDENTIFICADOR --}}
        <td class="align-middle">
            <span class="badge bg-light text-dark border rounded-1">
                <i class="fas fa-clock text-muted me-1"></i>
                Esperando Aceptación de Proyecto
            </span>
            <div class="small text-muted mt-1 font-monospace">
                @if(isset($proyecto->NUMERO_CONTROL_INTERNO))
                    {{ $proyecto->NUMERO_CONTROL_INTERNO }}/{{$proyecto->ID_TRAMITE}}
                @else
                    ID_TRAMITE: {{ $proyecto->ID_TRAMITE }}
                @endif
            </div>
        </td>

        {{-- 2. FECHA --}}
        <td class="align-middle">
            <div class="d-flex align-items-center text-muted small">
                <i class="fas fa-calendar-alt me-2"></i>
                <span class="font-monospace">
                    {{ isset($proyecto->FECHA_INGRESO) ? date('d/m/Y', strtotime($proyecto->FECHA_INGRESO)) : '-' }}
                </span>
            </div>
        </td>

        {{-- 3. INFORMACIÓN DEL PROYECTO --}}
        <td class="align-middle">
            <div class="fw-bold text-dark text-wrap" style="line-height: 1.4;">
            @if($proyecto->TIPO_ENTRADA === 'CIEX')
                IMPORTACIÓN DE SUSTANCIAS PELIGROSAS
            @else
                TRANSPORTE DE SUSTANCIAS PELIGROSAS
            @endif
            </div>
            <div class="mt-2">
                {{-- LÓGICA DOT / SEA --}}
                <span class="badge bg-light text-dark border rounded-1" style="font-size: 0.7em;">
                    {{ $proyecto->TIPO_ENTRADA  ?? 'SEA' }}
                </span>
            </div>
        </td>

        {{-- 4. TITULAR --}}
        <td class="align-middle">
            <div class="text-secondary small text-wrap">
                <i class="fas fa-user-tie me-1 text-muted"></i>
                {{ $proyecto->NOMBRE_TITULAR ?? 'Sin Titular' }}
            </div>
        </td>

        {{-- 5. ESTADO --}}
        <td class="align-middle px-2">
            <div class="badge bg-secondary text-white rounded-1 w-100 p-2 text-wrap lh-sm d-flex align-items-center justify-content-center" style="height: auto; min-height: 38px;">
                En verificación de tramite
            </div>
        </td>

        {{-- 6. ACCIONES --}}
        <td class="align-middle text-center">
            <a class="btn btn-primary btn-sm rounded-1 shadow-sm text-nowrap" 
               href="{{ route('view-tramites-matpel', $proyecto->ID_TRAMITE) }}" 
               title="Verificar y Apronar">
                <i class="fas fa-eye me-1"></i> Ver
            </a>
        </td>
    </tr>
@endforeach

{{-- PAGINACIÓN --}}
<tr>
    <td colspan="6" class="p-0 border-0">
        <div class="mt-2"></div>
    </td>
</tr>
<tr>
    <td colspan="6">
        @include('helpers.paginador', ['Datos' => $proyectos, 'cols' => 6])
    </td>
</tr>