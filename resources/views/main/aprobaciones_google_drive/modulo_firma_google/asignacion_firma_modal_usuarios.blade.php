<div class="card">
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

        <form id="FormAsignacionFirmantes" class="form-horizontal" method="POST" novalidate>
            @csrf
            <div>
                <div class="row">
                    <div class="col-sm-12 col-md-12">

                        <div class="col-sm-12 col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Usuarios: </label>
                                <select class="form-select selectBusqueda" name="usuarioFirma" id="usuarioFirma" required>
                                    @foreach ($usuarios as $usuario)
                                        <option value="{{ $usuario->USUA_ID }}">{{$usuario->USUA_NOMBRE}}</option>
                                    @endforeach
                                </select>
                            </div>
                       </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row-reverse">
                <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                <a id="guardar" type="button" onclick="MakeRequestData('{{ route('google.solicitudFirma-save') }}', '', true, '', 'POST', 1,'#FormAsignacionFirmantes', true)" class="btn btn-primary mx-4">
                    Guardar
                    &nbsp;
                    <i class="text-light fas fa-save"></i>
                </a>
            </div>
        </form>

    </div>
</div>


