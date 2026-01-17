{{-- resources/views/main/proyectos/data.blade.php --}}

@if (count($data_req) == 0)
    <tr>
        {{-- Ajustamos colspan a 7 porque fusionamos columnas --}}
        <td colspan="7" class="text-center py-5 text-muted">
            <i class="fas fa-search fa-2x mb-2 d-block"></i>
            <span class="d-block">No se encontraron registros</span>
        </td>
    </tr>
@else
    @foreach ($data_req as $dat)
    <tr class="align-middle">
        {{-- 1. ID --}}
        <td class="ps-3 text-muted font-weight-bold">
            {{$dat->PROY_ID}}
        </td>

        {{-- 2. FECHA DE INGRESO --}}
        <td>
            <div class="d-flex align-items-center text-secondary small fw-bold">
                <i class="fas fa-calendar-day me-2 text-muted"></i>
                {{date('d/m/Y', strtotime($dat->PROY_FCREACION))}}
            </div>
        </td>

        {{-- 3. INFORMACIÓN PRINCIPAL --}}
        <td style="max-width: 300px; white-space: normal;">
            <div class="d-flex flex-column">
                <span class="text-primary fw-bold lh-sm mb-1" title="{{$dat->PROY_NOMBRE}}">
                    {{$dat->PROY_NOMBRE}}
                </span>
                <small class="text-muted d-flex align-items-center">
                    <i class="fas fa-user-circle me-1"></i> {{$dat->TITU_NOMBRE}}
                </small>
                <div class="mt-1 small text-secondary">
                    <i class="fas fa-barcode me-1"></i> {{$dat->PROY_INICIALIDENTIFICADOR.$dat->PROY_IDENTIFICADOR. '-' . $dat->PROY_ANIOIDENTIFICADOR}}
                    @if($dat->PROY_ITEM_VUC !=null)
                        <span class="badge bg-light text-dark border ms-1">Trámite: {{ $dat->TRAMITE_DTC}}</span>
                    @endif
                </div>
            </div>
        </td>

        {{-- 4. ESTADO Y ACTIVIDAD (Parte inferior actualizada) --}}
<td style="max-width: 250px; white-space: normal;">
    <div class="d-flex flex-column">
        <span class="badge bg-blue-lt mb-1 w-fit">{{$dat->ESTG_NOMBRE}}</span>
        <small class="text-secondary lh-sm">
            {{$dat->ACTI_NOMBRE}}
        </small>
        
        <div class="mt-2 d-flex flex-column gap-1">
            @if(empty($dat->LISTA_TECNICOS_ASIGNADOS))
                <span class="badge bg-danger-lt w-fit" title="Sin evaluadores activos">
                    No asignado
                </span>
            @else
                {{-- Procesamos la cadena que viene de la BD: "Nombre|Tipo;;Nombre|Tipo" --}}
                @php
                    $tecnicos = explode(';;', $dat->LISTA_TECNICOS_ASIGNADOS);
                @endphp

                @foreach($tecnicos as $tecnico)
                    @php
                        $datosTec = explode('|', $tecnico);
                        $nombre = $datosTec[0] ?? '';
                        $tipo = $datosTec[1] ?? 0;
                        // Definir estilo según rol
                        $icono = ($tipo == 1) ? 'fa-leaf' : 'fa-balance-scale'; // 1:Ambiental, 2:Legal
                        $color = ($tipo == 1) ? 'bg-success-lt' : 'bg-azure-lt';
                        $rol = ($tipo == 1) ? 'Ambiental' : 'Legal';
                    @endphp

                    <span class="badge {{$color}} w-fit text-start border" title="Evaluador {{$rol}}">
                        <i class="fas {{$icono}} me-1"></i> {{ $nombre }}
                    </span>
                @endforeach
            @endif
        </div>
    </div>
</td>


        {{-- 5. FECHA ÚLTIMA ACTIVIDAD --}}
        <td>
            <div class="d-flex align-items-center text-muted small">
                @if (is_null($dat->PROY_FACTIVIDAD))
                    <span class="text-muted">-</span>
                @else
                    <i class="fas fa-clock me-2"></i>
                    {{date('d/m/Y', strtotime($dat->PROY_FACTIVIDAD))}}
                @endif
            </div>
        </td>

        {{-- 6. CLASIFICACIÓN (FUSIÓN: Categoría + Método + Origen DOT/SEA) --}}
        {{-- 6. CLASIFICACIÓN OPTIMIZADA --}}
<td>
    <div class="d-flex flex-column gap-1" style="width: 110px;">
        
        {{-- A. CATEGORÍA: Sólido para resaltar --}}
        <span class="badge bg-success text-white w-100 mb-1">
            {{$dat->CATE_NOMBRE}}
        </span>

        {{-- B. MÉTODO: Estilo suave (Light) --}}
        @if($dat->PROY_ITEM_VUC !=null)
            <span class="badge bg-secondary-lt w-100 border">DTC</span>
        @elseif ($dat->CATEGORIZACION == 1)
            <span class="badge bg-primary-lt w-100 border" style="color: #030F4F; border-color: #030F4F !important;">CATEG 2025</span>
        @else
            @if(strtotime($dat->PROY_FCREACION) >= strtotime('2017-08-01'))
                <span class="badge bg-azure-lt w-100 border">CATEG 2017</span>
            @else
                <span class="badge bg-light text-secondary w-100 border">SISTEMA</span>
            @endif
        @endif

       {{-- C. ORIGEN INSTITUCIONAL (Destacando SEA) --}}
                @if($dat->DOT == 1)
                    {{-- DOT: Color diferente pero menos agresivo (Púrpura suave u oscuro) --}}
                    <span class="badge bg-purple text-white w-100 shadow-sm" title="Dirección de Ordenamiento Territorial">DOT</span>
                @else
                    {{-- SEA: Color Principal Fuerte para destacar ATENCIÓN --}}
                    <span class="badge w-100 shadow-sm fw-bold border border-primary" 
                          style="background-color: #030F4F !important; color: #fff; font-size: 0.75rem;">
                        <i class="fas fa-star me-1 text-warning" style="font-size: 0.6rem;"></i> SEA
                    </span>
                @endif

    </div>
</td>

        {{-- 7. ACCIONES --}}
        <td class="text-end pe-3">
            <div class="btn-list flex-nowrap justify-content-end">
                @if (in_array(44, Session::get('privilegios')))
                    <a href="{{route('proyectos.detalle', $dat->PROY_ID)}}" 
                       class="btn btn-icon btn-outline-primary btn-sm rounded-circle" 
                       data-bs-toggle="tooltip" 
                       title="Ver Seguimiento">
                        <i class="fas fa-eye"></i>
                    </a>
                @endif

                @if(in_array(10, Session::get('privilegios')))
                    <div class="dropdown ms-1">
                        <button class="btn btn-icon btn-light btn-sm rounded-circle shadow-none border-0" 
                                type="button" 
                                data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v text-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow border-0 p-1">
                            @if(in_array(34, Session::get('privilegios')))
                                <a class="dropdown-item rounded small py-2" href="#" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 1])}}', '#modal-content', true, '#modal-used')">
                                    <i class="fas fa-check-circle me-2 text-success"></i> Aceptar/Anular
                                </a>
                            @endif
                            @if(in_array(35, Session::get('privilegios')))
                                <a class="dropdown-item rounded small py-2" href="#" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 2])}}', '#modal-content', true, '#modal-used')">
                                    <i class="fas fa-ban me-2 text-danger"></i> Abandonar
                                </a>
                            @endif
                            @if(in_array(36, Session::get('privilegios')))
                                <a class="dropdown-item rounded small py-2" href="#" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 3])}}', '#modal-content', true, '#modal-used')">
                                    <i class="fas fa-edit me-2 text-warning"></i> Modif. Resolución
                                </a>
                            @endif
                            @if(in_array(37, Session::get('privilegios')))
                                <a class="dropdown-item rounded small py-2" href="#" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 4])}}', '#modal-content', true, '#modal-used')">
                                    <i class="fas fa-sync me-2 text-info"></i> Recurso Rev.
                                </a>
                            @endif
                            @if(in_array(38, Session::get('privilegios')))
                                <a class="dropdown-item rounded small py-2" href="#" onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$dat->PROY_ID, 5])}}', '#modal-content', true, '#modal-used')">
                                    <i class="fas fa-tasks me-2 text-secondary"></i> Auditorías
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </td>
    </tr>
    @endforeach

    {{-- PAGINACIÓN DENTRO DEL BODY --}}
    <tr>
        {{-- Ajustamos colspan a 7 --}}
        <td colspan="7" class="p-0 border-0">
            <div class="mt-3 px-3">
                @include('helpers.paginador', ['Datos' => $data_req, 'cols' => 7])
            </div>
        </td>
    </tr>
@endif