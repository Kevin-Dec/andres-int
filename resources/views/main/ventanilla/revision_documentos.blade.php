@extends('layouts.template')
@section('pretittle', 'Revisión Técnica')
@section('tittle', 'Revisión de Documentación Categorización')

@section('content')
<style>
    /* Estilo para cortar texto largo (máximo 2 líneas) */
    .text-limit {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 400px;
        color: #555;
        white-space: pre-line;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s;
    }

    .btn-icon-lg {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .btn-icon-lg:hover {
        transform: scale(1.1);
    }
    .cursor-help { cursor: help; }
</style>

<div class="container-fluid">
    
    {{-- 1. Encabezado del Proyecto --}}
    <div class="card mb-4 border-0 shadow-sm border-start border-4 border-primary">
        <div class="card-body d-flex justify-content-between align-items-center py-4">
            <div>
                <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">
                    Expediente en Revisión
                </h6>
                <h3 class="mb-1 fw-bold text-primary">{{ $proyecto->PROY_NOMBRE }}</h3>
                <div class="d-flex align-items-center text-secondary">
                    <i class="fas fa-user-circle me-2"></i> 
                    <span class="me-3">{{ $proyecto->TITU_NOMBRE }}</span>
                    <span class="badge bg-light text-dark border">ID: {{ $proyecto->PROY_ID }}</span>
                </div>
            </div>
            <div>
                <button class="btn btn-outline-secondary rounded-pill px-4" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-2"></i> Volver a la lista
                </button>
            </div>
        </div>
    </div>

    {{-- 2. Lista de Documentos --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 text-dark">
                <i class="fas fa-folder-open me-2 text-warning"></i> Documentación Presentada
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-vcenter card-table align-middle">
                <thead class="bg-light text-uppercase text-muted small">
                    <tr>
                        <th class="ps-4">Tipo</th>
                        <th>Documento</th>
                        <th class="text-center">Estado</th>
                        <th>Observaciones Previas</th>
                        <th class="text-center pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todosLosDocs as $doc)
                    <tr id="fila-doc-{{$doc->TIPO_TABLA}}-{{$doc->ID}}">
                        {{-- Columna Tipo --}}
                        <td class="ps-4">
                            @if($doc->TIPO_TABLA == 1)
                                <span class="badge bg-blue-lt p-2 rounded">
                                    <i class="fas fa-tools me-1"></i> Técnico
                                </span>
                            @else
                                <span class="badge bg-purple-lt p-2 rounded">
                                    <i class="fas fa-balance-scale me-1"></i> Legal
                                </span>
                            @endif
                        </td>

                        {{-- Columna Nombre, Detalles y Archivo --}}
                        <td style="min-width: 250px;">
                            {{-- Título Principal --}}
                            <div class="fw-bold text-dark">{{ $doc->NOMBRE }}</div>

                            {{-- LISTA DE DETALLES ESPECÍFICOS (Solo para Técnicos) --}}
                            @if(isset($doc->LISTA_DETALLES) && count($doc->LISTA_DETALLES) > 0)
                                <div class="mt-2 mb-2 bg-light p-2 rounded border border-light">
                                    <small class="text-muted fw-bold d-block mb-1 text-uppercase" style="font-size: 0.7rem;">Contenido Requerido:</small>
                                    <ul class="mb-0 ps-3 small text-secondary" style="font-size: 0.85rem;">
                                        @foreach($doc->LISTA_DETALLES as $detalle)
                                            <li>{{ $detalle->NOMBRE_DOCUMENTO }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Comentario del Usuario --}}
                            @if($doc->COMENTARIOS_USUARIO)
                                <div class="bg-azure-lt p-2 mt-2 rounded border border-azure d-flex align-items-start small">
                                    <i class="fas fa-user-edit me-2 mt-1"></i>
                                    <div>
                                        <strong class="d-block text-uppercase" style="font-size: 0.7em; letter-spacing: 0.5px;">Nota del Usuario:</strong>
                                        <span class="fst-italic text-dark">"{{ $doc->COMENTARIOS_USUARIO }}"</span>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-2">
                                @if($doc->URL_VISUALIZAR != '#' && $doc->URL_VISUALIZAR != 'javascript:void(0);')
                                    <a href="{{ $doc->URL_VISUALIZAR }}" target="_blank" class="btn btn-sm btn-light border text-primary rounded-pill px-3">
                                        <i class="fas fa-external-link-alt me-1"></i> Ver PDF
                                    </a>
                                @else
                                    <span class="badge bg-secondary-lt text-muted cursor-help" title="El archivo físico no está disponible en este entorno">
                                        <i class="fas fa-server"></i> Local (No disponible)
                                    </span>
                                @endif
                            </div>
                        </td>

                        {{-- Columna Estado --}}
                        <td class="text-center">
                            @if($doc->ESTADO == 3)
                                <span class="badge bg-orange-lt">
                                    <i class="fas fa-clock me-1"></i> Pendiente
                                </span>
                            @elseif($doc->ESTADO == 5)
                                <span class="badge bg-green-lt">
                                    <i class="fas fa-check-circle me-1"></i> Admitido
                                </span>
                            @elseif($doc->ESTADO == 4)
                                <span class="badge bg-red-lt">
                                    <i class="fas fa-times-circle me-1"></i> Observado
                                </span>
                            @endif
                        </td>

                        {{-- Columna Observaciones --}}
                        <td style="max-width: 350px;">
                            @if($doc->COMENTARIOS_REVISION)
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-comment-alt text-muted mt-1 me-2 small"></i>
                                    <div>
                                        <div class="text-limit">
                                            {{ $doc->COMENTARIOS_REVISION }}
                                        </div>
                                        @if(strlen($doc->COMENTARIOS_REVISION) > 100)
                                            <a href="javascript:void(0)" 
                                               class="small text-primary text-decoration-none fw-bold mt-1 d-inline-block"
                                               data-texto="{{ $doc->COMENTARIOS_REVISION }}"
                                               onclick="verObservacionCompleta(this.getAttribute('data-texto'))">
                                                Leer todo
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small fst-italic">-- Sin observaciones --</span>
                            @endif
                        </td>

                        {{-- Columna Acciones --}}
                        <td class="text-center pe-4">
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="btn btn-icon-lg btn-success shadow-sm" 
                                        onclick="procesarDocumento({{ $doc->TIPO_TABLA }}, {{ $doc->ID }}, 5, '{{ $doc->NOMBRE }}')"
                                        data-bs-toggle="tooltip" title="Aprobar Documento">
                                    <i class="fas fa-check"></i>
                                </button>

                                <button class="btn btn-icon-lg btn-danger shadow-sm" 
                                        onclick="abrirModalObservacion({{ $doc->TIPO_TABLA }}, {{ $doc->ID }}, '{{ $doc->NOMBRE }}')"
                                        data-bs-toggle="tooltip" title="Rechazar / Observar">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 3. BARRA DE DICTAMEN FINAL (UX MEJORADO) --}}
    @php
        // Cálculos
        $totalDocs = $todosLosDocs->count();
        $pendientes = $todosLosDocs->where('ESTADO', 3)->count();
        $observados = $todosLosDocs->where('ESTADO', 4)->count();
        $admitidos = $todosLosDocs->where('ESTADO', 5)->count();
        
        $listoParaDictaminar = ($pendientes == 0 && $totalDocs > 0);

        // Porcentajes para la barra
        $pctAdmitidos = ($totalDocs > 0) ? ($admitidos / $totalDocs) * 100 : 0;
        $pctObservados = ($totalDocs > 0) ? ($observados / $totalDocs) * 100 : 0;
    @endphp

    <div class="card mt-4 border-0 shadow-lg overflow-hidden position-relative">
        
        {{-- Barra de Progreso Superior --}}
        <div class="progress" style="height: 6px; border-radius: 0;">
            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pctAdmitidos }}%"></div>
            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $pctObservados }}%"></div>
        </div>

        <div class="card-body py-4">
            <div class="row align-items-center">
                
                {{-- LADO IZQUIERDO: ESTADO DEL PROCESO --}}
                <div class="col-md-7">
                    @if (!$listoParaDictaminar)
                        {{-- Estado: EN PROGRESO --}}
                        <div class="d-flex align-items-center text-muted">
                            <div class="spinner-border spinner-border-sm me-3 text-secondary" role="status"></div>
                            <div>
                                <h4 class="mb-1 fw-bold">Revisión en curso...</h4>
                                <p class="mb-0 small">
                                    Faltan revisar <strong>{{ $pendientes }}</strong> documentos para poder emitir dictamen.
                                </p>
                            </div>
                        </div>
                    @elseif ($observados > 0)
                        {{-- Estado: NO FAVORABLE --}}
                        <div class="d-flex align-items-center text-danger">
                            <div class="bg-danger text-white rounded-circle p-3 me-3">
                                <i class="fas fa-exclamation-triangle fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold">Expediente No Admisible</h4>
                                <p class="mb-0 small text-dark">
                                    Se han detectado <strong>{{ $observados }}</strong> documentos con inconsistencias. 
                                    El trámite debe ser devuelto.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- Estado: FAVORABLE --}}
                        <div class="d-flex align-items-center text-success">
                            <div class="bg-success text-white rounded-circle p-3 me-3">
                                <i class="fas fa-check fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold">Expediente Completo</h4>
                                <p class="mb-0 small text-dark">
                                    Todos los documentos cumplen con los requisitos. 
                                    Listo para pasar a evaluación.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- LADO DERECHO: ACCIÓN FINAL --}}
                <div class="col-md-5 text-end border-start">
                    
                    @if (!$listoParaDictaminar)
                        <button class="btn btn-light text-muted w-100 py-3 disabled" disabled style="opacity: 0.7">
                            <i class="fas fa-lock me-2"></i> Acciones Bloqueadas
                        </button>
                    @else
                        @if ($observados > 0)
                            {{-- BOTÓN RECHAZAR --}}
                            <button class="btn btn-danger w-100 py-3 shadow-sm fw-bold text-uppercase" 
                                    onclick="dictaminarExpediente('NO_ADMITIR')"
                                    style="letter-spacing: 1px;">
                                <i class="fas fa-undo-alt me-2"></i> No Admitir y Devolver
                            </button>
                            <small class="d-block mt-2 text-danger fw-bold">
                                <i class="fas fa-info-circle"></i> Regresará a etapa de carga (Estado 8)
                            </small>
                        @else
                            {{-- BOTÓN ADMITIR --}}
                            <button class="btn btn-success w-100 py-3 shadow-sm fw-bold text-uppercase" 
                                    onclick="dictaminarExpediente('ADMITIR')"
                                    style="letter-spacing: 1px;">
                                <i class="fas fa-file-signature me-2"></i> Admitir Ingreso
                            </button>
                            <small class="d-block mt-2 text-success fw-bold">
                                <i class="fas fa-info-circle"></i> Pasará a Evaluación Técnica (Estado 1)
                            </small>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>

</div>

{{-- Modal para Observaciones --}}
<div class="modal fade" id="modalObservacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Observar Documento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border mb-3">
                    <small class="text-muted text-uppercase fw-bold">Documento:</small><br>
                    <strong id="lblNombreDoc" class="text-dark"></strong>
                </div>
                <input type="hidden" id="txtTipoTabla">
                <input type="hidden" id="txtIdDoc">
                <div class="mb-2">
                    <label class="form-label fw-bold">Describa la inconsistencia:</label>
                    <textarea class="form-control bg-light" id="txtObservacion" rows="5" placeholder="Ej: El documento no es legible o falta la firma del titular..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger rounded-pill px-4" onclick="guardarObservacion()">
                    <i class="fas fa-save me-2"></i> Guardar Observación
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Inicializar Tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    function verObservacionCompleta(texto) {
        Swal.fire({
            title: 'Observación Completa',
            text: texto,
            width: '600px',
            confirmButtonText: 'Cerrar',
            confirmButtonColor: '#6c757d',
            customClass: {
                htmlContainer: 'text-start'
            }
        });
    }

    // Función para Aprobación Directa (Estado 5)
    function procesarDocumento(tipoTabla, idDoc, estado, nombreDoc) {
        Swal.fire({
            title: '¿Admitir Documento?',
            text: "El documento será marcado como válido.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, admitir',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                enviarDatos(tipoTabla, idDoc, estado, null);
            }
        });
    }

    // Funciones para Observación (Estado 4)
    function abrirModalObservacion(tipoTabla, idDoc, nombreDoc) {
        $('#txtTipoTabla').val(tipoTabla);
        $('#txtIdDoc').val(idDoc);
        $('#lblNombreDoc').text(nombreDoc);
        $('#txtObservacion').val(''); // Limpiar
        $('#modalObservacion').modal('show');
    }

    function guardarObservacion() {
        let tipo = $('#txtTipoTabla').val();
        let id = $('#txtIdDoc').val();
        let obs = $('#txtObservacion').val();

        if(obs.trim() === '') {
            Swal.fire('Atención', 'Debe escribir una observación para continuar.', 'warning');
            return;
        }

        $('#modalObservacion').modal('hide');
        enviarDatos(tipo, id, 4, obs);
    }

    // AJAX para procesar documento individual
    function enviarDatos(tipoTabla, idDoc, estado, observacion) {
        $.ajax({
            url: "{{ route('ventanilla.documento.procesar') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                tipo_tabla: tipoTabla,
                id_documento: idDoc,
                estado: estado,
                observacion: observacion
            },
            success: function(response) {
                Swal.fire({
                    title: '¡Actualizado!',
                    text: 'El estado del documento ha sido guardado.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload(); 
                });
            },
            error: function(error) {
                console.log(error);
                Swal.fire('Error', 'No se pudo guardar el cambio. Intente nuevamente.', 'error');
            }
        });
    }

    // AJAX para Dictamen Final del Expediente
    function dictaminarExpediente(accion) {
        let titulo = accion === 'ADMITIR' ? '¿Admitir Expediente?' : '¿No Admitir Expediente?';
        let texto = accion === 'ADMITIR' 
            ? 'El proyecto pasará a la etapa de Evaluación (Estado 1).' 
            : 'El proyecto será devuelto al titular para subsanar observaciones (Estado 8).';
        let colorBtn = accion === 'ADMITIR' ? '#2fb344' : '#d33';

        Swal.fire({
            title: titulo,
            text: texto,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: colorBtn,
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, confirmar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('ventanilla.dictaminar.ingreso') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_proyecto: "{{ $proyecto->PROY_ID }}",
                        accion: accion
                    },
                    success: function(response) {
                        Swal.fire({
                            title: '¡Procesado!',
                            text: response.mensaje,
                            icon: 'success'
                        }).then(() => {
                            // Redirigir a la lista principal
                            window.location.href = "{{ route('ventanilla_verificacion.index') }}";
                        });
                    },
                    error: function(error) {
                        console.log(error);
                        Swal.fire('Error', 'Ocurrió un error al procesar la solicitud.', 'error');
                    }
                });
            }
        });
    }
</script>
@endsection