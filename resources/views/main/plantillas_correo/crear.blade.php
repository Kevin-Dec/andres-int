<x-modal-card>

    @slot('titulo')
        Información de la plantilla
    @endslot

    @slot('body')
        <form id="form-editor" novalidate>
            @csrf
            <div>
                @include('main.plantillas_correo.form')
            </div>
        </form>
    @endslot

    @slot('opciones')
        <button onclick="saveEditor()"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>

<script>

    function saveEditor(){
        let info = CKEDITOR.instances['FORC_FORMATO'].getData();
        $('#FORC_FORMATO').val(info);

        MakeRequestData('{{ route('plantillas.guardar') }}', '{{$request->Contenedor}}'
                    , true, '#modal-used', 'POST', {{ $request->Id == 0 ? 6 : 3 }}, '#form-editor', true, true);
    }
</script>
