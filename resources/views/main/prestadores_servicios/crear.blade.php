<div class="card">
    <label id="lblAddPrestador" class="d-none">¿Estas seguro que quieres agregar un nuevo prestador al proyecto?</label>
    <div class="card-body">
        <form action="{{route('prestadores-proyectos.guardar')}}" id="form_data" 
            class="form-horizontal" method="POST" novalidate>                 
            @csrf
            <div>
                @include('main.prestadores_servicios.form')
            </div>
            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="gurdar_data(1,'#lblAddPrestador')" class="btn btn-primary mx-4">                
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>
<x-modal>
    <x-slot name="title">Prestador</x-slot>
    <x-slot name="mb_data"> loading...</x-slot>
</x-modal>