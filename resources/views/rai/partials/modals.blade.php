{{-- 1. MODAL: HISTORIAL DE RECHAZOS/OBSERVACIONES --}}
<div class="modal fade" id="modalHistorialRechazos" tabindex="-1" aria-labelledby="historialLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="historialLabel"><i class="fas fa-history"></i> Historial de Devoluciones</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(isset($historialObservaciones) && count($historialObservaciones) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Etapa</th>
                                    <th>Observación / Detalle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($historialObservaciones as $hist)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($hist->fecha_ejecucion)->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($hist->estp_id_nuevo == 4) <span class="badge bg-warning text-dark">Subsanar</span>
                                            @elseif($hist->estp_id_nuevo == 9) <span class="badge bg-danger">No Admitido</span>
                                            @else <span class="badge bg-secondary">Estado {{ $hist->estp_id_nuevo }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $hist->detalle_adicional }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">No hay historial de rechazos registrado para este proyecto.</div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- 2. MODAL: SUBIR DOCUMENTO (TÉCNICO, LEGAL O ESTUDIO) --}}
<div class="modal fade" id="modalSubirDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('documento.subir') }}" method="POST" enctype="multipart/form-data" id="formSubirDoc">
                @csrf
                <div class="modal-header bg-sea text-white">
                    <h5 class="modal-title"><i class="fas fa-upload"></i> Cargar Documento</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Inputs ocultos que se llenan con JS --}}
                    <input type="hidden" name="identificador" id="inputIdentificador">
                    <input type="hidden" name="tipo" id="inputTipo">

                    <div class="mb-3">
                        <label class="form-label">Seleccione el archivo (PDF):</label>
                        <input type="file" name="archivo" class="form-control" accept="application/pdf" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Comentario (Opcional):</label>
                        <textarea name="comentario" class="form-control" rows="2" placeholder="Ingrese aclaraciones si es necesario..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar Archivo</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 3. MODAL: VER ÚLTIMA OBSERVACIÓN (ESPECÍFICA DE UN DOCUMENTO) --}}
<div class="modal fade" id="modalUltimaObservacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-comment-dots"></i> Observación del Técnico</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border">
                    <p id="textoObservacion" class="mb-0 font-weight-bold text-dark"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

{{-- 4. MODAL GENÉRICO GRANDE (Para cargar vistas AJAX, ej: Titulares) --}}
<div class="modal fade" id="BigModalInfo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="modal-content">
            {{-- El contenido se carga vía AJAX --}}
        </div>
    </div>
</div>

{{-- SCRIPT PARA QUE FUNCIONEN LOS DATOS DINÁMICOS DE LOS MODALES --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Lógica para el Modal de Subir Documento
        var modalSubir = document.getElementById('modalSubirDocumento');
        modalSubir.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; 
            var id = button.getAttribute('data-identificador');
            var tipo = button.getAttribute('data-tipo');
            
            var inputId = modalSubir.querySelector('#inputIdentificador');
            var inputTipo = modalSubir.querySelector('#inputTipo');

            inputId.value = id;
            inputTipo.value = tipo;
        });

        // Lógica para el Modal de Ver Observación
        var modalObs = document.getElementById('modalUltimaObservacion');
        modalObs.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var texto = button.getAttribute('data-observacion');
            var modalBodyText = modalObs.querySelector('#textoObservacion');
            
            modalBodyText.textContent = texto ? texto : 'Sin observaciones detalladas.';
        });
    });
</script>