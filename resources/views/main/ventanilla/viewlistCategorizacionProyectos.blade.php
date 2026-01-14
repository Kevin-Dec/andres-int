@foreach($proyectos as $Proyecto)
    @php
        $claseFila = '';
        if($Proyecto->ESTP_ID == 10) $claseFila = 'table-success';
        if($Proyecto->ESTP_ID == 9)  $claseFila = 'table-danger';
    @endphp

    <tr id="ProyectoCat-Item{{$Proyecto->PROY_ID}}" class="{{ $claseFila }}">

        {{-- 1. IDENTIFICADOR --}}
        <td class="align-middle">
            @if (empty($Proyecto->PROY_IDENTIFICADOR))
                <span class="badge bg-light text-dark border rounded-1">
                    <i class="fas fa-clock text-muted me-1"></i> Pendiente
                </span>
                <div class="small text-muted mt-1 font-monospace">PROY-ID: {{$Proyecto->PROY_ID}}</div>
            @else
                <div class="d-flex flex-column">
                    <span class="badge rounded-1" style="background-color: #030F4F; font-size: 0.85em;">
                        {{$Proyecto->PROY_INICIALIDENTIFICADOR}}{{$Proyecto->PROY_IDENTIFICADOR}}-{{$Proyecto->PROY_ANIOIDENTIFICADOR}}
                    </span>
                    <small class="text-muted mt-1">
                        {{ \Carbon\Carbon::parse($Proyecto->PROY_FCREACION)->format('d/m/Y') }}
                    </small>
                </div>
            @endif
        </td>

        {{-- 2. NOMBRE PROYECTO --}}
        <td class="align-middle">
            <div class="fw-bold text-dark text-wrap" style="line-height: 1.4;">
                {{ $Proyecto->PROY_NOMBRE }}
            </div>
            <div class="mt-2">
                <span class="badge bg-light text-dark border rounded-1" style="font-size: 0.7em;">
                    {{ $Proyecto->DOT == 1 ? 'DOT' : 'SEA' }}
                </span>
                @if ($Proyecto->NIVEL)
                    <span class="badge bg-info text-dark bg-opacity-10 border border-info rounded-1 ms-1" style="font-size: 0.7em;">
                        CATE: N{{ $Proyecto->NIVEL == 7 ? '2' : $Proyecto->NIVEL }}
                    </span>
                @endif
            </div>
        </td>

        {{-- 3. TITULAR --}}
        <td class="align-middle">
            @if ($Proyecto->TITU_ID == 93 || empty($Proyecto->TITU_NOMBRE))
                <span class="text-muted small">-- Sin Titular --</span>
            @else
                <div class="text-secondary small text-wrap">
                    <i class="fas fa-user-tie me-1 text-muted"></i> 
                    {{ $Proyecto->TITU_NOMBRE }}
                </div>
            @endif
        </td>

        {{-- 4. ESTADO (CORREGIDO) --}}
        <td class="align-middle px-2">
            @php
                $estadoClass = match($Proyecto->ESTP_ID) {
                    1 => 'bg-info text-white',       
                    4 => 'bg-warning text-dark',    
                    7 => 'bg-secondary text-white', 
                    10 => 'bg-success text-white',  
                    9 => 'bg-danger text-white',    
                    default => 'bg-light text-dark border'
                };
            @endphp
            {{-- 
               CAMBIOS CLAVE AQUÍ:
               1. Usamos <div> en lugar de <span> para mejor control de bloque.
               2. 'h-auto': Permite que crezca si hay 2 líneas.
               3. 'text-wrap': Fuerza el salto de línea.
               4. 'lh-sm': Interlineado pequeño para que se vea bien si son 2 líneas.
            --}}
            <div class="badge {{ $estadoClass }} rounded-1 w-100 p-2 text-wrap lh-sm d-flex align-items-center justify-content-center" 
                 style="height: auto; min-height: 38px;">
                {{ $Proyecto->ESTP_NOMBRE }}
            </div>
        </td>

        {{-- 5. ACCIONES --}}
        <td class="align-middle text-center">
            <a class="btn btn-primary btn-sm rounded-1 shadow-sm text-nowrap" 
               href="{{route('rai.resultado', [$Proyecto->PROY_ID])}}" 
               title="Verificar y Dictaminar">
                <i class="fas fa-eye me-1"></i> Ver
            </a>
        </td>
    </tr>
@endforeach

<tr>
    <td colspan="5" class="p-0 border-0">
        <div class="mt-2">
            @include('helpers.paginador', ['Datos' => $proyectos, 'cols' => 5])
        </div>
    </td>
</tr>