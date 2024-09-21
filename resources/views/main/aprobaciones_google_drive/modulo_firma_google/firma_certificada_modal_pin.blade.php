
<div class="card">
    <label id="lblAddSolicitudFirma" class="d-none">¿Estas seguro que quieres agregar una nueva programación?</label>
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

        <form id="FormPinCertificada" method="POST" class="form-horizontal"  novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        @if ($tipoFirma == 1)
                             <label id="tipo" class="">Su firma habilitada es: <strong><span class="badge bg-primary heartbeat" >CERTIFICADA</span></strong></label>
                        @elseif ($tipoFirma == 0)
                             <label id="tipo" class="">Su firma habilitada es : <strong><span class="badge bg-light heartbeat" style="color: black;border : 1px solid gray">SIMPLE</span></strong></label>
                        @else
                           <label id="tipo" class=""><strong>FIRMA NO ESPECIFICADA</strong></label>
                        @endif
                         <hr>
                        <div class="mb-3 row">
                            <label class="form-label col">Ingrese su PIN de firma electrónica </label>
                            <div class="col">
                                <input type="password" class="form-control" id="pin" name="pin"  required autofocus>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-outline-secondary" type="button" name="togglePassword" id="togglePassword">
                                    <i id="iconoFirmar" class="fa fa-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comentarios:  </label>
                                <textarea class="form-control" id="comentarioFirma" name="comentarioFirma" rows="3" placeholder="Puedes agregar un comentario de firma o dejar el campo vacio..." ></textarea>
                            </div>

                        </div>


                        <input hidden type="text" class="form-control" id="position"  name="position" value="{{ $posicion }}" required></input>
                        <input hidden type="text" class="form-control" id="npage"  name="npage" value="{{ $npage }}" required></input>
                        <input hidden type="text" class="form-control" id="solicitudFirmaId"  name="solicitudFirmaId" value="{{ $solicitudFirmaId }}" required></input>


                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('google.firma_certificada_firmar') }}', '', true, '', 'POST', 7,'#FormPinCertificada', true)" class="btn btn-primary mx-4">
                    Aceptar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>

    </div>
</div>

<script>

        window.onload = function() {
            document.getElementById('pin').focus();
        };

        var pinInput = document.getElementById("pin");
        var toggleButton = document.getElementById("togglePassword");
        var icono = document.getElementById("iconoFirmar");



        toggleButton.addEventListener("click", function() {

            if (pinInput.type == "password") {
                pinInput.type = "text";
                icono.classList.remove("fa fa-eye-slash");
                icono.classList.add("fa fa-eye");

            } else {
                pinInput.type = "password";
                icono.classList.remove("fa fa-eye");
                icono.classList.add("fa fa-eye-slash");

            }
        });

</script>

<script>
    function completarProcesoFirmaFirmar () {
        console.log("Prueba");
        ValidarForm(IdForm);

        if(ValidarForm(IdForm) == false) {

        var DataSend = getDataRequest(IdForm, params);
        LoadingAlert();

        $.ajax({
            type: 'POST',
            url: '{{ route('google.firma_certificada_firmar') }}',
            data: DataSend,
            timeout: 800000,
            async: true,
            success: function(response) {
                Alerts.close();

                if(response == 'credenciales') {
                    Swal.fire({
                    title: '¡Error!',
                    text: 'Para hacer uso de la firma certificada , debe carga su usuario y contraseña FEC en SEA',
                    icon: 'error'
                    });

                } elseif (response == 'pin') {

                    Swal.fire({
                    title: '¡Error!',
                    text: 'Pin de firma incorrecto',
                    icon: 'error'
                    });


                } else {

                    window.location.href = '{{ route("google.redireccionarFirmado") }}' + '/' + response;

                }


            },
            error: function(error) { ErrorRequest(error); }
        });
    }
}

</script>


