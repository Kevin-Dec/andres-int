<x-modal-card>

    @slot('titulo')
    Modulos de acceso del perfil
    @endslot

    @slot('body')
        <div class="accordion" id="accordion-example">
            <div class="accordion-item">
                @foreach($Menus as $item)
                    @include('main.perfiles.menu_item')

                    <div id="ItemView-{{ $item->MENU_ID }}" class=" collapse" data-bs-parent="#accordion-example" style="">
                        <div class="accordion-body p-0">
                            <div class="card">
                                <div id="MenuItems-{{ $item->MENU_ID }}"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @endslot


    @slot('opciones')
    <a href="#" class="btn btn-outline-danger col-12" data-bs-dismiss="modal">Cancelar &nbsp; <i class="fas fa-times"></i> </a>
    @endslot

</x-modal-card>
