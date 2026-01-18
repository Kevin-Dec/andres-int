@php
    $configVisual = [
        'ENTRADA' => ['titulo' => 'ENTRADA (Afluente)', 'color' => 'orange', 'icono' => 'fa-sign-in-alt'],
        'SALIDA' => ['titulo' => 'SALIDA (Efluente Tratado)', 'color' => 'success', 'icono' => 'fa-sign-out-alt'],
        'RECEPTOR' => ['titulo' => 'MEDIO RECEPTOR (Río/Quebrada)', 'color' => 'cyan', 'icono' => 'fa-water'],
        'LODO' => ['titulo' => 'LODOS RESIDUALES', 'color' => 'dark', 'icono' => 'fa-cubes'],
    ];
    $hayDatos = false;
@endphp

<div class="space-y-4">
    @foreach($grupos as $punto => $subgrupos)
        @php
            // Comprobamos si hay al menos un parámetro en cualquiera de los subgrupos de este punto
            $tieneParametros = collect($subgrupos)->contains(fn($c) => $c->isNotEmpty());
        @endphp

        @if($tieneParametros)
            @php $hayDatos = true; @endphp
            
            {{-- TARJETA PRINCIPAL POR PUNTO DE MONITOREO --}}
            <div class="card border-start-0 border-end-0 border-bottom-0 border-top-2 border-{{ $configVisual[$punto]['color'] }} shadow-sm">
                <div class="card-header bg-{{ $configVisual[$punto]['color'] }}-lt">
                    <h3 class="card-title text-{{ $configVisual[$punto]['color'] }}">
                        <i class="fas {{ $configVisual[$punto]['icono'] }} me-2"></i>
                        {{ $configVisual[$punto]['titulo'] }}
                    </h3>
                </div>
                
                <div class="card-body p-2">
                    {{-- ITERAR SOBRE LOS SUBGRUPOS (Obligatorios, Básicos, etc.) --}}
                    @foreach($subgrupos as $nombreSubgrupo => $parametros)
                        @if($parametros->isNotEmpty())
                            
                            {{-- ACORDEÓN PARA "MEDIO RECEPTOR" --}}
                            @if($punto == 'RECEPTOR')
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ Str::slug($nombreSubgrupo) }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ Str::slug($nombreSubgrupo) }}" aria-expanded="false">
                                            {{ $nombreSubgrupo }}
                                            <span class="badge bg-secondary ms-auto">{{ $parametros->count() }} parámetros</span>
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ Str::slug($nombreSubgrupo) }}" class="accordion-collapse collapse" data-bs-parent="#accordion-receptor">
                                        <div class="accordion-body p-0">
                                            @include('admin-dsh.simulador._tabla_parametros', ['parametros' => $parametros])
                                        </div>
                                    </div>
                                </div>
                            @else
                            {{-- TABLAS NORMALES PARA OTROS PUNTOS --}}
                                <div class="mb-3">
                                    <h4 class="subheader">{{ $nombreSubgrupo }}</h4>
                                    @include('admin-dsh.simulador._tabla_parametros', ['parametros' => $parametros])
                                </div>
                            @endif

                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>

{{-- Mensaje si no hay nada en ningún grupo --}}
@if(!$hayDatos)
    <div class="empty bg-white shadow-sm rounded p-5">
        <div class="empty-icon"><i class="fas fa-search text-muted" style="font-size: 3rem;"></i></div>
        <p class="empty-title">Sin Resultados</p>
        <p class="empty-subtitle text-muted">
            No se encontraron requisitos para la configuración seleccionada.
        </p>
    </div>
@endif