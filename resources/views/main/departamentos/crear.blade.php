<x-modal-card>

    @slot('titulo')
        Información del departamento
    @endslot

    @slot('body')
    <form id="frmDepa" novalidate>
        @csrf
        <div>
            @include('main.departamentos.form')
        </div>
    </form>

    @endslot


    @slot('opciones')

        <button onclick="MakeRequestData('{{ route('departamentos.guardar') }}', '{{$request->Contenedor}}'
                    , true, '#modal-used', 'POST', {{ $request->Id == 0 ? 6: 3 }}, '#frmDepa', true, true)"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
