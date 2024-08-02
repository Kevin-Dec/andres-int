<script>
    var variable = $('.id');
    $(document).ready(function() {
        $('.id p').on('click', function() {
            if ($(this).hasClass('row-selected')) {
                $(this).addClass('row-selected');
            } else {
                cleanTr();
                $(this).addClass('row-selected');
            }
            AppendDataRequest('{{ route('cambiar-evaluacion') }}', 'POST', '', '', 1, 'IdEvaluacion/' +
                $(this).attr('idEvaluacion'));
        })

        function cleanTr() {
            $('.row-selected').each(function(index, element) {
                $(element).removeClass('row-selected');
            })
        }
    })
</script>

<x-modal-card>

    @slot('titulo')
        Lista de procesos del proyecto
    @endslot

    @slot('body')

        ...
        <div>
            <input type="text" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $datos['idEvaluacion'] }}"
                hidden>
            <input type="text" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $datos['idDetalle'] }}" hidden>

            @if (count($datos['procesos']) == 0)
                <span colspan="6">
                    <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
                </span>
            @else
                @foreach ($datos['procesos'] as $key => $item)
                    <div class="id card-body @if (Session::get('EvalActual')->EVAL_ID == $item->EVAL_ID) row-selected @endif">
                        <p class="card-body" value="{{ $item->CATE_NOMBRE }}" idEvaluacion="{{ $item->EVAL_ID }}">
                            <input id="nombre" class="nombre" name="nombre" type="text"
                                value="{{ $item->CATE_NOMBRE }}" hidden>
                            {{ $item->CATE_NOMBRE }}<br>
                            {{ $item->EVAL_FECHACATEGORIZACION }}<br>
                            {{ $item->CATE_DESCRIPCION }}<br>
                            Actividad: {{ $item->ACTI_NOMBRE }}<br>
                            Estado General: {{ $item->ESTG_NOMBRE }}<br>
                        </p>

                    </div>
                @endforeach
            @endif
        </div>
        ...

    @endslot


    @slot('opciones')
        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
