<div class="row">
    <div class="col-12 d-flex justify-content-between">
            <h3>Documentos productos de la Auditoria o Inspección</h3>
            <button class="btn btn-primary mb-2" type="button"
            onclick="
            MakeRequestData('{{route('tabAuditoria-modal')}}', '#modal-content', true, '#modal-used', 'POST',
2, '', false, false, ['Id/0', 'Total/{{count($Auditorias)}}', 'Contenedor/#tabAuditorias_list'])">
                Nuevo documento &nbsp; <i class="fas fa-plus"></i>
            </button>
    </div>

    <div class="col-12" id="tabAuditorias_list">
        @if(count($Auditorias) > 0)
            @foreach($Auditorias as $key => $item)
                @include('main.proyectos.detalle-tabs.auditoria.item-auditoria')
            @endforeach
        @else
            <div class="card px-4 py-3" id="contenidoDocumentos"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></div>
        @endif
    </div>
</div>
