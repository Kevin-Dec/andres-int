
<x-modal-card>

    @slot('titulo')
        Vista previa
    @endslot

    @slot('body')

    <div class="mb-3">
        <small class="text-muted">Pregunta</small>
        <label class="form-label"> {{ $datos['pregunta']->PREG_NOMBRE }} </label>

        @if($datos['input_type'] != 'seleccion' )
            <input type="{{$datos['input_type']}}" class="form-control" name="nombre_campo" id="nombre_campo">
        @else
            <select class="form-select" name="CATE_ID" id="CATE_ID" required>
                @foreach ($datos['list_opciones'] as $item)
                    <option value="{{$item->PREO_ID}}"> <i class="text-muted fas fa-american-sign-language-interpreting"></i> {{$item->OPCI_NOMBRE}}</option>
                @endforeach
            </select>
        @endif
        <div class="d-flex flex-row-reverse mt-3">
            <input type="submit" class="btn btn-primary" value="Evaluar">
        </div>

    </div>

    @endslot


    @slot('opciones')

    <a onclick="MakeRequestData('{{route('preguntas.detalle', $datos['pregunta']->PREG_ID )}}', '#modal-content', true)" class="btn btn-light"
        data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
    @endslot

</x-modal-card>
