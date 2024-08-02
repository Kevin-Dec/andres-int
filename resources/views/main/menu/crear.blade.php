
<x-modal-card>

    @slot('titulo')
        Información del menú
    @endslot

    @slot('body')
    <form id="frmMenu"  class="form-horizontal" method="POST" novalidate>
        @csrf
        <div>
            @include('main.menu.form')
        </div>
    </form>

    @endslot


    @slot('opciones')
        <button class="btn btn-outline-dark ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>

        <button onclick="MakeRequestData('{{ route('menus.guardar') }}', '{{$request->Contenedor}}'
                , true, '#modal-used', 'POST', {{ $request->Id == 0 ? 6: 3 }}, '#frmMenu', true, true)"
                class="btn btn-success" type="button">
                Guardar &nbsp; <i class="fas fa-save"></i>
        </button>
    @endslot

</x-modal-card>
