@foreach($proyectos as $proyecto)
    <tr id="ProyectoCat-Item{{$proyecto->PROY_ID}}">

        {{-- 1. IDENTIFICADOR (Mantenemos tu diseño exacto) --}}
        <td class="align-middle">
            <span class="badge bg-light text-dark border rounded-1">
                <i class="fas fa-clock text-muted me-1"></i>
                {{ $proyecto->ESTP_NOMBRE ?? 'Pendiente' }}
            </span>
            <div class="small text-muted mt-1 font-monospace">
                @if(isset($proyecto->PROY_INICIALIDENTIFICADOR))
                    {{ $proyecto->PROY_INICIALIDENTIFICADOR }}{{$proyecto->PROY_IDENTIFICADOR}}-{{$proyecto->PROY_ANIOIDENTIFICADOR}}
                @else
                    PROY-ID: {{ $proyecto->PROY_ID }}
                @endif
            </div>
        </td>

        {{-- 2. FECHA (NUEVA COLUMNA - Aquí estaba el hueco) --}}
        <td class="align-middle">
            <div class="d-flex align-items-center text-muted small">
                <i class="fas fa-calendar-alt me-2"></i>
                <span class="font-monospace">
                    {{ isset($proyecto->PROY_FCREACION) ? date('d/m/Y', strtotime($proyecto->PROY_FCREACION)) : '-' }}
                </span>
            </div>
        </td>

        {{-- 3. INFORMACIÓN DEL PROYECTO --}}
        <td class="align-middle">
            <div class="fw-bold text-dark text-wrap" style="line-height: 1.4;">
                {{ $proyecto->PROY_NOMBRE }}
            </div>
            <div class="mt-2">
                <span class="badge bg-light text-dark border rounded-1" style="font-size: 0.7em;">
                    DOT
                </span>
                @if(isset($proyecto->CATE_NOMBRE) || isset($proyecto->CATEGORIA))
                    <span class="badge bg-info text-dark bg-opacity-10 border border-info rounded-1 ms-1" style="font-size: 0.7em;">
                        CATE: {{ $proyecto->CATE_NOMBRE ?? $proyecto->CATEGORIA ?? 'N/A' }}
                    </span>
                @endif
            </div>
        </td>

        {{-- 4. TITULAR --}}
        <td class="align-middle">
            <div class="text-secondary small text-wrap">
                <i class="fas fa-user-tie me-1 text-muted"></i>
                {{ $proyecto->TITU_NOMBRE ?? 'Sin Titular' }}
            </div>
        </td>

        {{-- 5. ESTADO --}}
        <td class="align-middle px-2">
            <div class="badge bg-secondary text-white rounded-1 w-100 p-2 text-wrap lh-sm d-flex align-items-center justify-content-center" style="height: auto; min-height: 38px;">
                En verificación categorización
            </div>
        </td>

        {{-- 6. ACCIONES --}}
        <td class="align-middle text-center">
            {{-- Asegúrate que la ruta sea la correcta, tomé la de tu HTML --}}
            <a class="btn btn-primary btn-sm rounded-1 shadow-sm text-nowrap" 
               href="{{ route('rai.resultado', $proyecto->PROY_ID) }}" 
               title="Verificar y Dictaminar">
                <i class="fas fa-eye me-1"></i> Ver
            </a>
        </td>
    </tr>
@endforeach

{{-- PAGINACIÓN: Cambiamos colspan a 6 --}}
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