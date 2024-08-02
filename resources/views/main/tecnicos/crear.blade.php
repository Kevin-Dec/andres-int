<script>
    function AddUser(usuario){
        $('#nombre-user').val($(`#name-user-${usuario}`).html());
        $('#USUA_ID').val(usuario);
    }


    $("body").on("submit", "#formTecnico", function(event) {
        let url = $(this).attr('href');
    });
</script>

<x-modal-card>

    @slot('titulo')
        Agregar técnico
    @endslot

    @slot('body')
    <form id="formTecnico" novalidate>
        @csrf
        <div>
            @include('main.tecnicos.form')
        </div>
    </form>

    @endslot


    @slot('opciones')

        <button onclick="MakeRequestData('{{ route('tecnico.guardar') }}', '{{$request->Contenedor}}'
                    , true, '#modal-used', 'POST', {{ $request->Accion }}, '#formTecnico', true, true)"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>

