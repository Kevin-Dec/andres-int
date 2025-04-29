<div class="ml-5 mt-3 mb-5 mr-5 card-body bg-white shadow-lg container-fluid" style="heigth:100%">
    <div class="col-12 row">
        <div class="col-12 m-0 p-0 row mt-3 mb-3">
            <div class=" d-flex justify-content-between col-12">
                <h2 class="font-weight-bold justify-content-start">Resultados Obtenidos</h2>
                <div hidden class="font-weight-bold justify-content-end">
                    <h1>Valor ISA<span class="badge bg-warning rounded-pill heartBeat"><strong
                                id="sumatoriaTotalISA">4</strong></span></h1>
                </div>

                <div class="font-weight-bold justify-content-end">
                    <a href="{{ route('reporte.pdf')}}" class="btn text-white heartBeat"  target="_blank" style="padding-bottom: 10px;border-radius:20px;background-color: #030F4F">
                        <i class="fas fa-file-pdf"></i> Descargar Reporte
                    </a>
                </div>
            </div>&nbsp;&nbsp;
            <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
        </div>
    </div>

    <div class="col-md-12 prueba row">
        <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 ">
            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h6 class="card-title mt-3">Indice de la Naturaleza de la Actividad</h6>
                            <p class="card-text" style="color: #030F4F">INA</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion == 0)
                                    <button class="btn sidenav-dark text-white" style="border-radius: 20px"
                                        onclick="LoadPage('{{route('cargar-escenarios-ina')}}')">Editar
                                    </button>    
                                @endif
                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$inaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">+</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Indice de Significancia Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">ISA</p>
                            <div class="col-md-6 mb-3">
                                <button class="btn btn-warning text-white" style="border-radius: 20px"
                                    onclick="redirigirMapa()">Verificar</button>
                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$isaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">+</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Indice de Potencial de Impacto Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">PIA</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion == 0)
                                    <button class="btn sidenav-dark text-white" style="border-radius:20px"
                                    onclick="LoadPage('{{route('pia.index')}}')">Editar
                                    </button>    
                                @endif
                                
                            </div>
                            <div class="col-md-6">
                                Indice
                                <h1><strong class="index-value">{{$piaProyecto}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">=</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Relevancia de Impacto Ambiental</h5>
                            <p class="card-text" style="color: #030F4F">RIA</p>
                            <div class="col-md-6 mb-3">
                                <button hidden class="btn sidenav-dark text-white rounded-3"
                                    onclick="LoadPage('{{route('pia.index')}}')">Editar</button>
                            </div>
                            <div class="col-md-6">
                                Resultado
                                <h1><strong class="index-value">{{$ria}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plus-sign">=</div>

            <div class="card-container">
                <div class="card h-100">
                    <div class="container">
                        <div class="row">
                            <h5 class="card-title mt-3">Categorización Ambiental de proyecto</h5>
                            <p class="card-text" style="color: #030F4F">Categoría</p>
                            <div class="col-md-6 mb-3">
                                @if ($seguimientoCategorizacion == 0)
                                    <button class="btn btn-success text-white rounded-3" style="border-radius: 20px"
                                        onclick="MakeRequestData('{{route('agregar.titularidad', [0])}}', '#modal-content', true, '#BigModalInfo')">Continuar
                                        proceso
                                    </button>
                                @endif
                            </div>
                            <div class="col-md-6">
                                Resultado
                                <h1><strong class="index-value"
                                        style="color: #030F4F">{{$categorizacion}}</strong></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </br>

    <div class="col-xl-12 col-lg-12 col-md-12 col-xs-1 p-0 m-0">
        <div class="card my-2 h-100">
            <div class="card-body p-3">
                <!-- Inicio de las pestañas -->
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="detalle-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#detalle" type="button" role="tab" aria-controls="detalle"
                            aria-selected="true"><strong>Información general del proyecto</strong>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reporte-tab" style="color: #030F4F" data-bs-toggle="tab" data-bs-target="#reporte"
                            type="button" role="tab" aria-controls="reporte" aria-selected="false"><strong>Detalle de indices</strong>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="documentos-tab" style="color: #030F4F" data-bs-toggle="tab"
                            data-bs-target="#documentos" type="button" role="tab" aria-controls="documentos"
                            aria-selected="false"><strong>Documentacion técnica requerida</strong>
                        </button>
                    </li>
                </ul>
                <!-- Contenido de las pestañas -->
                <div class="tab-content" id="myTabContent">
                    <!-- Pestaña: Detalle del Proyecto -->
                    <div class="tab-pane fade show active" id="detalle" role="tabpanel"
                        aria-labelledby="detalle-tab">
                        <div class="row">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center">
                                    <h5 hidden class="m-0" style="color: #030F4F"><b>Detalle de proyecto</b></h5>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end me-2">
                                @if ($seguimientoCategorizacion == 0)
                                <button class="btn sidenav-dark text-white" style="border-radius: 20px;margin-top:7px;margin-bottom:7px"
                                    onclick="LoadPage('{{route('categorizacion.generales-form' ,[2,$datosGenerales->PROY_ID])}}')">
                                    Editar
                                  </button>    
                                @endif
                                
                                <form action="#" method="POST" class="ms-2">
                                    @csrf
                                    <input type="hidden" name="IdProyecto" value="prueba">
                                    <button hidden class="btn colorSea text-white" href="#" formtarget="_blank">
                                        <i class="fas fa-cloud-download-alt"></i>&nbsp;&nbsp;Documento
                                    </button>
                                                                            
                                </form>
                            </div>
                            <hr hidden class="sidebar-divider colorSea col-12 ms-0 mt-2">

                            <div class="col-lg-6">
                                <div class="ps-3 pe-3 pt-1 pb-3">
                                    <div class="p-1">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12">
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_NOMBRE }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Identificador:</span>&nbsp;
                                                    PROY-{{ $datosGenerales->PROY_ID }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Monto:</span>&nbsp; $
                                                    {{ $datosGenerales->PROY_MONTO }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Departamento:</span>&nbsp;
                                                    {{ $departamento->DEPA_NOMBRE }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Municipio:</span>&nbsp;
                                                    {{ $municipio->MUNI_NOMBRE }}
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Área del proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->AREA }} m<sup>2</sup>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Descripción del proyecto:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_DESCRIPCION }}
                                                </div>
                                                <div class="mb-2">
                                                    <span class="fw-bold fs-5">Dirección:</span>&nbsp;
                                                    {{ $datosGenerales->PROY_DIRECCION }}
                                                </div>
                                                <div hidden class="mb-2">
                                                    <span class="fw-bold fs-5">Tipo Proyecto:</span>&nbsp; Sector de
                                                    prueba
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 card-body p-0" id="map"
                                style="height: 400px; border-radius: 8px;"></div>
                        </div>
                    </div>
                    <!-- Pestaña: Reporte -->
                    <!-- Pestaña: Reporte -->
                    <div class="tab-pane fade" id="reporte" role="tabpanel" aria-labelledby="reporte-tab">
                      <div class="row">
                          <div class="col-12">
                              <!-- Subtabs para los índices -->
                              <ul class="nav nav-pills mb-3" id="subtab-indices" role="tablist">
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link active" id="sub-naturaleza-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-naturaleza" type="button" role="tab"
                                          aria-controls="sub-naturaleza" aria-selected="true">
                                          Índice naturaleza actividad
                                      </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="sub-potencial-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-potencial" type="button" role="tab"
                                          aria-controls="sub-potencial" aria-selected="false">
                                          Índice potencial impacto ambiental
                                      </button>
                                  </li>
                                  <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="sub-significancia-tab" data-bs-toggle="pill"
                                          data-bs-target="#sub-significancia" type="button" role="tab"
                                          aria-controls="sub-significancia" aria-selected="false">
                                          Índice significancia ambiental
                                      </button>
                                  </li>
                              </ul>

                              <!-- Contenido de los subtabs -->
                              <div class="tab-content" id="subtab-indices-content">
                                  <!-- Subtab: Índice naturaleza actividad -->
                                  <div class="tab-pane fade show active" id="sub-naturaleza" role="tabpanel"
                                      aria-labelledby="sub-naturaleza-tab">
                                      <div class="reporte-container">
                                          @foreach ($detalleIna as $item)
                                              <div class="actividad">
                                                  <div class="actividad-header">
                                                      <div>
                                                          {{ $item['ACTIVIDAD'] }}<br>
                                                          <small>Grupo: {{ $item['GRUPO'] }} | Clase: {{ $item['CLASE'] }}</small>
                                                      </div>
                                                      <div hidden>ID_INA: {{ $item['ID_INA'] }}</div>
                                                  </div>

                                                  <div class="actividad-body">
                                                      @if ($item['tipo'] === 'con_indices')
                                                          @foreach ($item['indices'] as $indice)
                                                              <div class="indice-row">
                                                                  <span>{{ $indice['INDICE'] }}</span>
                                                                  <span class="badge-info">Ponderación: {{ $indice['PONDERACION'] }}</span>
                                                              </div>
                                                          @endforeach
                                                      @elseif ($item['tipo'] === 'valor_directo')
                                                          <div class="texto-italic">Valor calculado directamente</div>
                                                          <div class="badge-success">Ponderacion: {{ $item['VALOR'] }}</div>
                                                      @endif
                                                  </div>
                                              </div>
                                          @endforeach
                                      </div>
                                  </div>

                                  <!-- Subtab: Índice potencial impacto ambiental -->
                                  <div class="tab-pane fade" id="sub-potencial" role="tabpanel" aria-labelledby="sub-potencial-tab">
                                    <div class="row">
                                      <div class="col-12">
                                          <div class="reporte-container">
                                              @foreach ($detallePia as $categoria => $escenarios)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>CEIA: {{ $categoria }}</strong>
                                                          </div>
                                                      </div>
                                  
                                                      <div class="actividad-body">
                                                          @foreach ($escenarios as $escenario)
                                                              <div class="indice-row">
                                                                  <span>{{ $escenario['ESCENARIO'] }}</span>
                                                                  <span class="badge-info">Ponderación: {{ $escenario['VALOR'] }}</span>
                                                              </div>
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @endforeach
                                          </div>  
                                      </div>
                                  </div>
                                  
                                  </div>

                                  <!-- Subtab: Índice significancia ambiental -->
                                  <div class="tab-pane fade" id="sub-significancia" role="tabpanel" aria-labelledby="sub-significancia-tab">
                                    <div class="row">
                                      <div class="col-12">
                                          {{-- CONSERVAN ATRIBUTOS DEL PAISAJE --}}
                                          <h6 class="mt-4" style="color: #030F4F">CONSERVAN ATRIBUTOS DEL PAISAJE</h6>
                                          <div class="reporte-container">
                                              @forelse ($conservanIsa as $categoria => $items)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>{{ $categoria }}</strong>
                                                          </div>
                                                      </div>
                                  
                                                      <div class="actividad-body">
                                                          @foreach ($items as $item)
                                                              <div class="indice-row">
                                                                  <span><strong>Subactividad:</strong> {{ $item->SUBACTIVIDAD }}</span>
                                                                  <span class="badge-info">Área polígono: {{ $item->AREA }}</span>
                                                                  <span class="badge-info">% Área : {{ $item->PORCENTAJE_AREA }}</span>
                                                                  <span class="badge-info">Ponderación: {{ $item->VALOR }}</span>
                                                              </div>
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @empty
                                                  <div class="alert" style="background-color: #F0F0F0">No se aplicó este criterio.</div>
                                              @endforelse
                                          </div>
                                  
                                          {{-- NO CONSERVAN ATRIBUTOS DEL PAISAJE --}}
                                          <h6 class="mt-5" style="color: #030F4F">NO CONSERVAN ATRIBUTOS DEL PAISAJE</h6>
                                          <div class="reporte-container">
                                              @forelse ($noConservanIsa as $categoria => $items)
                                                  <div class="actividad">
                                                      <div class="actividad-header">
                                                          <div>
                                                              <strong>{{ $categoria }}</strong>
                                                          </div>
                                                      </div>
                                  
                                                      <div class="actividad-body">
                                                          @foreach ($items as $item)
                                                              <div class="indice-row">
                                                                  <span class="badge-info">Área polígono: {{ $item->AREA }}</span>
                                                                  <span class="badge-info">% Área: {{ $item->PORCENTAJE_AREA }}</span>
                                                                  <span class="badge-info">Ponderación<noscript></noscript>: {{ $item->VALOR }}</span>
                                                              </div>
                                                          @endforeach
                                                      </div>
                                                  </div>
                                              @empty
                                                  <div class="alert" style="background-color: #F0F0F0">No se aplicó este criterio.</div>
                                              @endforelse
                                          </div>
                                      </div>
                                  </div>
                                  
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>

                    <!-- Pestaña: Documentos Requeridos -->
                    <div class="tab-pane fade" id="documentos" role="tabpanel" aria-labelledby="documentos-tab">
                        <div class="row">
                            <div class="col-12">
                                    @forelse ($documentosTecnicos as $aspecto => $items)
                                    <div class="mb-5 p-3 bg-white rounded-4 shadow-sm">
                                        <div class="actividad">
                                            <div class="actividad-header border-bottom pb-2 mb-3">
                                                <strong class="fs-5" style="color: #030F4F">ASPECTO: {{ $aspecto }}</strong>
                                            </div>
                                
                                            <div class="actividad-body d-flex flex-column gap-3">
                                                @foreach ($items->unique('NOMBRE_DOCUMENTO') as $item)
                                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center px-4 py-3 bg-light rounded-3 shadow-sm w-100">
                                                        
                                                        {{-- Info del documento --}}
                                                        <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                                                            <span class="badge bg-primary fs-6 px-3 py-2">
                                                                {{ $item->CODIGO }}
                                                            </span>
                                                            <span class="fw-semibold text-dark">
                                                                {{ $item->NOMBRE_DOCUMENTO }}
                                                            </span>
                                                        </div>
                                
                                                        @if ($seguimientoCategorizacion == 1)
                                                        {{-- Acciones --}}
                                                        <div  class="d-flex align-items-center gap-3 mt-3 mt-md-0 d-none">
                                
                                                            {{-- Botón subir --}}
                                                            <button class="btn btn-success rounded-pill d-flex align-items-center gap-2 px-3 py-2"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalSubirDocumento"
                                                                    data-doc-cat-id="{{ $item->DOC_CAT_ID ?? '' }}"
                                                                    data-doc-id="{{ $item->ID_DOCAT ?? '' }}"
                                                                    data-codigo="{{ $item->CODIGO }}"
                                                                    data-nombredoc="{{$item->NOMBRE_DOCUMENTO}}">
                                                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                                                <span>Subir</span>
                                                            </button>
                                
                                                            {{-- Botón ver archivo --}}
                                                            <a href="{{ $item->RUTA_ARCHIVO ?? '#' }}"
                                                            target="_blank"
                                                            class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2 px-3 py-2 @if(empty($item->RUTA_ARCHIVO)) disabled @endif"
                                                            title="Ver documento">
                                                                <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                                                                <span>Ver</span>
                                                            </a>
                                
                                                            {{-- Estado --}}
                                                            @php
                                                                $estado = match((int) ($item->ESTADO ?? 1)) {
                                                                    4 => 'Aprobado',
                                                                    3 => 'Rechazado',
                                                                    2 => 'Enviado',
                                                                    default => 'Pendiente',
                                                                };
                                                                $badgeClass = match($estado) {
                                                                    'Aprobado' => 'success',
                                                                    'Enviado' => 'primary',
                                                                    'Rechazado' => 'danger',
                                                                    default => 'warning'
                                                                };
                                                            @endphp
                                                            <span class="badge bg-{{ $badgeClass }} fw-normal px-3 py-2">
                                                                {{ $estado }}
                                                            </span>
                                                        </div>
                                                        @endif
                                
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="alert alert-warning">No se encontraron documentos para este proyecto.</div>
                                @endforelse
                                
                                    <!-- Modal Subir Documento -->
                                    <div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-labelledby="modalSubirDocumentoLabel" aria-hidden="true" data-bs-backdrop="false">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <form id="formSubirDocumento" method="POST" action="{{ route('documento.subir') }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
                                                @csrf
                                                <div class="modal-header bg-white border-bottom rounded-top-4 py-3 px-4">
                                                    <div class="w-100">
                                                        <h5 class="text-primary fw-bold mb-1" id="modalSubirDocumentoLabel">
                                                            <span id="codigoDocumento" class="badge bg-primary fs-6 px-3 py-2">CODIGO</span> &rarr; <span id="nombreDocumento">NOMBRE_DOCUMENTO</span>
                                                        </h5>
                                                    </div>
                                                    <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                </div>

                                                <div class="modal-body bg-light rounded-bottom-4 px-4 py-4">
                                                    <input type="hidden" name="doc_cat_id" id="doc_cat_id">
                                                    <input type="hidden" name="doc_id" id="docId">

                                                    <div class="mb-3">
                                                        <label for="archivo" class="form-label fw-semibold" style="color: #030F4F">Seleccionar archivo (PDF)</label>
                                                        <input type="file" class="form-control border-1 shadow-sm" name="archivo" accept="application/pdf" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="comentario" class="form-label fw-semibold" style="color: #030F4F">Comentarios :</label>
                                                        <textarea type="text" class="form-control border-1 shadow-sm" name="comentario" id="comentario" cols="30" rows="6"></textarea>
                                                    </div>
                                                </div>

                                                <div class="modal-footer bg-white border-0 rounded-bottom-4 justify-content-end px-4 pb-4">
                                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary rounded-pill px-4">Subir</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                            
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fin de las pestañas -->
            </div>
        </div>
    </div>

    </br>

    </br>
    <div class="container-fluid card">
        <div class="row align-items-center justify-content-between">
            <div class="col">
                <h4 style="color: #030F4F">Actividades seleccionadas</h4>
            </div>
            <div class="col-auto">
                @if ($seguimientoCategorizacion == 0)
                    <button class="btn sidenav-dark text-white" style="border-radius: 20px;margin-top:5px"
                        onclick="LoadPage('{{route('index_ina')}}')">Editar
                    </button>    
                @endif
                
            </div>
        </div>
        <hr>
        <div class="row">
            @foreach($subActividadesGuardadas as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100" style="background-color:#E8E9EA">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#030F4F">{{ $elemento->SUBACTIVIDAD }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>
    <div class="container-fluid card">
        <div class="row">
            <h4 style="color: #030F4F">Clases INA seleccionadas</h4>
            <hr>
            @foreach($actividadesInaSeleccionadas as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100" style="background-color:#030F4F">
                    <div class="card-body">
                        <h5 class="card-title" style="color:white">{{ $elemento->ACTIVIDAD }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>
    <div class="container-fluid card">
        <div class="row">
            <h4 style="color: #030F4F">Áreas ISA interceptadas por polígono</h4>
            <hr>
            @foreach($categoriasIsa as $elemento)
            <div class="col-md-4" style="margin-bottom: 15px; margin-top:15px">
                <div class="card h-100 position-relative" style="background-color: #E0E5F1">
                    <div class="card-body">
                        <!-- Porcentaje en la esquina superior derecha -->
                        <div style="
                                position: absolute;
                                top: 10px;
                                right: 10px;
                                background-color: #ff6347;
                                color: white;
                                padding: 5px 12px;
                                border-radius: 50px;
                                font-size: 0.85rem;
                                font-weight: bold;
                                box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                            ">
                            Porcentaje: {{ $elemento['porcentaje'] }}%
                        </div>

                        <!-- Título de la categoría -->
                        <h3 class="card-title" style="color:#030F4F; margin-top: 40px">
                            {{ $elemento['categoria'] }}
                        </h3>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    </br>

    <p hidden class="text-center" id="CoorProyecto">
        {{ $datosGenerales->PROY_UBICACION}}
    </p>

    
    <script>
        $(document).ready(function () {
        $('#formSubirDocumento').on('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    // Desactiva botón para evitar doble envío
                    $('#formSubirDocumento button[type="submit"]').prop('disabled', true).text('Subiendo...');
                },
                success: function (response) {
                    // Cierra el modal
                    $('#modalSubirDocumento').modal('hide');

                    // Recarga parcial o total (aquí se puede mejorar con Vue/Livewire si quieres)
                    location.reload();
                },
                error: function (xhr) {
                    console.error(xhr);
                    alert('Ocurrió un error al subir el archivo.');
                },
                complete: function () {
                    $('#formSubirDocumento button[type="submit"]').prop('disabled', false).text('Subir');
                }
            });
        });

        const modal = document.getElementById('modalSubirDocumento');
        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
    
            const docCatId = button.getAttribute('data-doc-cat-id') || '';
            const docId = button.getAttribute('data-doc-id') || '';
            const codigo = button.getAttribute('data-codigo') || '';
            const nombre = button.getAttribute('data-nombredoc') || ''; 
    
            // Llenamos campos del modal
            document.getElementById('doc_cat_id').value = docCatId;
            document.getElementById('docId').value = docId;
            document.getElementById('codigoDocumento').textContent = codigo;
            document.getElementById('nombreDocumento').textContent = nombre;
            document.getElementById('mostrarDocCatId').textContent = docCatId;
            document.getElementById('campoDocCatId').value = docCatId;
        });

    });    
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD9CTMk051T01OPEiJu433_FD6O7-kdGHo&signed_in=true&libraries=drawing&callback=initMap">
    </script>

    <script>
        var map;
        var shapes = [];
        var zoomUser = 0;
        var latUser = "";
        var LngUser = "";
        var myPolygon = "";

        function initMap() {

            var Polygon = $('#CoorProyecto').text();

            if (latUser == "") {

                var arr = [];
                var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
                sets[0] = sets[0].replace('(', '');
                var latlong = sets[0].split(",");

                latUser = parseFloat(latlong[0]);
                LngUser = parseFloat(latlong[1]);
            }

            var latlng = new google.maps.LatLng(latUser, LngUser);

            map = new google.maps.Map(document.getElementById('map'), {
                center: latlng,
                zoom: 19,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });

            geocoder = new google.maps.Geocoder();
            drawingManager = new google.maps.drawing.DrawingManager({
                drawingMode: google.maps.drawing.OverlayType.MARKER,
                drawingControl: false,
                drawingControlOptions: {
                    position: google.maps.ControlPosition.TOP_CENTER,
                    drawingModes: [
                        google.maps.drawing.OverlayType.POLYGON
                    ]
                },
                markerOptions: {
                    icon: '../Images/marcadoro.png'
                },
                circleOptions: {
                    fillColor: '#ffff00',
                    fillOpacity: 1,
                    strokeWeight: 5,
                    clickable: false,
                    editable: true,
                    zIndex: 1
                }
            });

            drawingManager.setMap(map);

            if (Polygon.length > 0) {
                var arr = [];
                var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
                for (i = 0; i < sets.length; ++i) {
                    var latlong = sets[i].replace('(', '').split(",");
                    arr.push(new google.maps.LatLng(parseFloat(latlong[0]), parseFloat(latlong[1])))
                }

                myPolygon = new google.maps.Polygon({
                    paths: arr,
                    draggable: false,
                    editable: false
                });

                myPolygon.setMap(map);
            }
        }

    </script>


    <style>
    .documento-row {
            display: flex;
            align-items: center;
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 10px;
            border-radius: 0.5rem;
        }

    .reporte-container {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .actividad {
            border: 1px solid #ccc;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 6px;
        }

        .actividad-header {
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 6px 10px;
            border-bottom: 1px solid #ccc;
            display: flex;
            justify-content: space-between;
        }

        .actividad-body {
            padding: 6px 10px;
        }

        .indice-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #ddd;
            padding: 4px 0;
        }

        .badge-info {
            background-color: #e6f0fa;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .badge-success {
            background-color: #d4edda;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .texto-italic {
            font-style: italic;
            color: #666;
        }


        .configurar {
            width: auto;
            height: auto;
        }

        .d-flex {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .card-container {
            width: 200px;
            margin: 5px;
        }

        .card {
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .card-2 {
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .plus-sign {
            font-size: 2rem;
            font-weight: bold;
            margin: 5px 10px;
            line-height: 2.5rem;
        }

        .card-title {
            font-size: 1rem;
            text-align: center;
        }

        .card-text {
            text-align: center;
            font-weight: bold;
        }

        .index-value {
            font-size: 2.5rem;
        }

        .container {
            padding: 10px;
        }

        button {
            font-size: 0.875rem;
        }
    </style>
    <!-- Incluye Bootstrap JS (asegúrate de que esté incluido en tu proyecto) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function redirigirMapa() {
            const coorTexto = document.getElementById('CoorProyecto').innerText.trim();
        
            if (!coorTexto) {
                alert('No hay coordenadas disponibles.');
                return;
            }
        
            const coordenadas = coorTexto
                .replaceAll('(', '')
                .replaceAll(')', '')
                .split(',')
                .map(coord => coord.trim());
        
            if (coordenadas.length % 2 !== 0) {
                alert('Formato de coordenadas inválido.');
                return;
            }
        
            const pares = [];
            for (let i = 0; i < coordenadas.length; i += 2) {
                const lat = coordenadas[i];
                const lng = coordenadas[i + 1];
                pares.push(`${lng},${lat}`);
            }
        
            const wherestr = pares.join(',');
            const url = `https://visorsima.ambiente.gob.sv/map?wherestr=${wherestr}&gtype=polygon`;
        
            window.open(url, '_blank');
        }
        </script>
        
</div>
