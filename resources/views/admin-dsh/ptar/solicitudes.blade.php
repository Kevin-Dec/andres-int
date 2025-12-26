@extends('layouts.template') {{-- CORRECCIÓN APLICADA AQUÍ --}}

@section('tittle', 'Solicitudes de Vinculación')

@section('content')
<div class="container-fluid">
    
    <h3 class="font-weight-bold text-primary">Solicitudes de Vinculación de PTAR</h3>
    <p class="mb-4 text-muted">Aquí se listan las plantas que los usuarios han solicitado gestionar. Apruebe o rechace cada solicitud.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>PTAR (Código)</th>
                            <th>Solicitado por (Gestor)</th>
                            <th>Calidad</th>
                            <th>Dueño Legal (Registrado)</th>
                            <th class="text-center" width="25%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($solicitudes as $ptar)
                            <tr>
                                <td>
                                    <strong>{{ $ptar->nombre_ptar }}</strong><br>
                                    <small class="text-primary">{{ $ptar->codigo_dsh }}</small>
                                </td>
                                <td>
    @if($ptar->gestor)
        <a href="{{ route('admin.dsh.titular.detalle', $ptar->gestor->TITU_ID) }}" target="_blank" title="Ver detalle del titular">
            {{ $ptar->gestor->TITU_NOMBRE }}
            <i class="fas fa-external-link-alt fa-xs ms-1"></i>
        </a>
    @else
        <span class="text-muted">No definido</span>
    @endif
</td>
                                <td>
                                    <span class="badge {{ $ptar->calidad_representante == 'TITULAR' ? 'bg-info' : 'bg-secondary' }} text-white">
                                        {{ $ptar->calidad_representante }}
                                    </span>
                                </td>
                                <td>
                                    {{ optional($ptar->titularLegal)->TITU_NOMBRE ?? 'Sin Titular Legal Registrado' }}
                                </td>
                                <td class="text-center">
                                    {{-- FORMULARIO DE ACCIONES --}}
                                    <form action="{{ route('admin.dsh.ptar.procesar') }}" method="POST" class="form-acciones">
                                        @csrf
                                        <input type="hidden" name="id_ptar" value="{{ $ptar->id_ptar }}">
                                        
                                        <button type="submit" name="accion" value="APROBAR" class="btn btn-success btn-sm m-1">
                                            <i class="fas fa-check"></i> Aprobar
                                        </button>
                                        
                                        <button type="button" class="btn btn-danger btn-sm m-1 btn-rechazar">
                                            <i class="fas fa-times"></i> Rechazar
                                        </button>

                                        {{-- Campo oculto para el motivo de rechazo --}}
                                        <input type="hidden" name="motivo_rechazo" class="motivo_rechazo_input">
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay solicitudes pendientes por el momento.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $solicitudes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

{{-- SCRIPT PARA EL MODAL DE RECHAZO --}}
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-rechazar').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            
            Swal.fire({
                title: 'Motivo del Rechazo',
                input: 'textarea',
                inputPlaceholder: 'Especifique por qué se rechaza esta solicitud...',
                inputAttributes: { 'aria-label': 'Motivo del rechazo' },
                showCancelButton: true,
                confirmButtonText: 'Confirmar Rechazo',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#d33',
                preConfirm: (motivo) => {
                    if (!motivo) {
                        Swal.showValidationMessage('El motivo es obligatorio para rechazar.');
                    }
                    return motivo;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Ponemos el motivo en el input oculto
                    form.querySelector('.motivo_rechazo_input').value = result.value;
                    
                    // Creamos un input para la acción y enviamos el formulario
                    let actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'accion';
                    actionInput.value = 'RECHAZAR';
                    form.appendChild(actionInput);
                    
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection