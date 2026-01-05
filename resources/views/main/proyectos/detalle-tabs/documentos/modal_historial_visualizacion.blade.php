<div class="modal-header">
    <h5 class="modal-title">
        <i class="fas fa-history text-muted"></i> Historial de Accesos y Notificaciones
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    @if($logs->count() > 0)
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Nombre</th>
                        <th>DUI</th>
                        <th>IP Origen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td class="text-muted">
                            {{ date('d/m/Y h:i A', strtotime($log->LOGV_FECHA)) }}
                        </td>
                        <td>
                            <strong>{{ $log->LOGV_NOMBRE }}</strong>
                        </td>
                        <td>
                            {{ $log->LOGV_DUI }}
                        </td>
                        <td class="text-muted small">
                            {{ $log->LOGV_IP }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty text-center p-4">
            <div class="empty-icon">
                <i class="fas fa-eye-slash fa-3x text-muted"></i>
            </div>
            <p class="empty-title">Sin registros</p>
            <p class="empty-subtitle text-muted">
                No existe registro de visualización por el titular a través del enlace seguro, disponible solo para visualizaciones apartir del 2026
            </p>
        </div>
    @endif
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
</div>