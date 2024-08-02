<div class="card">
    <label id="lblAddCredenciales" class="d-none">¿Estas seguro que quieres agregar estas credenciales?</label>
    <div class="card-body">
        <form id="FormAgregarCredenciales" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">

                    @if ($usuario!= null && $contraseña!= null)
                        <div class="alert alert-success" style="background-color: #d1e7dd; color: #0f5132; " role="alert">
                            Sus credenciales de firma electrónica certificada(FEC) están cargadas en SEA
                        </div>
                    @else
                        <div class="alert alert-danger" style="background-color: #f8d7da; color: #842029;" role="alert">
                           No posee credenciales de firma electrónica certificada(FEC) cargadas en SEA
                        </div>
                    @endif

                    <div  class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Id usuario: </label>
                            <input class="form-control" id="ID_USUARIO_FIRMA"  name="ID_USUARIO_FIRMA"   required />
                        </div>
                    </div>

                    <div  class="col-sm-12 col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input class="form-control" id="CONTRASENIA_USUARIO_FIRMA" name="CONTRASENIA_USUARIO_FIRMA"   required/>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardarCredenciales" type="button" onclick="MakeRequestData('{{ route('credenciales.guardar') }}', '', true, '', 'POST', 1,'#FormAgregarCredenciales', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>
    </div>
</div>
