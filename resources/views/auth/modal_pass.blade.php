<x-modal-card>

    @slot('titulo')
        Solicitud cambio de contraseña
    @endslot

    @slot('body')

    <form class="row m-0" novalidate id="ForgetPassForm">
        @csrf
        <div class="form-group">
            <label>Ingrese su correo electrónico</label>
            <input type="email" class="form-control" id="Email" name="Email" required/>
        </div>
    </form>
    @endslot

    @slot('opciones')

    <button class="btn btn-outline-primary" type="button"
    onclick="saveDataResultView('{{route('olvido-pass.mail')}}',  'POST', 'ForgetPassForm', '', 3, false)"><i class="fas fa-paper-plane"></i> &nbsp; Enviar</button>
    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class="fas fa-times"></i> &nbsp; Cancelar</button>
    @endslot

</x-modal-card>
