<x-modal-card>
    @slot('titulo')
        Notificaciones
    @endslot

    @slot('body')
        <div class="table-responsive">
            @csrf
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>ASUNTO</th>
                        <th>FECHA</th>
                        <th>VER</th>
                    </tr>
                </thead>
                <tbody class="contentPager" id="TableNoty" link='#TableNoty' >
                    @include('main.inicio.notificacion-item')
                </tbody>
            </table>
        </div>
    @endslot

    @slot('opciones')

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cerrar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>

