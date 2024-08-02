<x-modal-card>

    @slot('titulo')
       Solicitud de aprobación
    @endslot

    @slot('body')

    <script type="text/javascript">
            $(document).ready(function() {
                $('.selectBusqueda').select2({


                });
            });

    </script>

        <div class="card">
            <div class="card-body">
                <form id="formAgregarAprobacion" class="form-horizontal" method="POST" novalidate>
                    @csrf
                    <div>
                        <div class="row">
                            <input hidden  type="text" class="form-control" name="basename" id="basename" value="{{ $basename }}" placeholder="" maxlength="255">

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Tipo aprobación: </label>
                                        <select class="selectBusqueda form-control"  style="width: 100%" name="tipoAprobacion" id="tipoAprobacion" required >
                                            @foreach ($tipoAprobacion as $tipo)
                                              <option value="{{ $tipo->ID_TIPO_APROBACION }}">{{ $tipo->TIPO}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Solicitar aprobación a: </label>
                                        <select class=" selectBusqueda form-control" style="width: 100%" name="solicitudUsuario" id="solicitudUsuario" required>
                                                @foreach ($usuarios as $usuario)
                                                    <option value="{{ $usuario->USUA_ID}}">{{ $usuario->USUA_NOMBRE }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                </div>

                               <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Comentarios de solicitud: </label>
                                        <textarea class="form-control" name="comentariosSolicitud" cols="80" rows="10" id="comentariosSolicitud" value="" placeholder="" required></textarea>
                                    </div>
                                </div>

                            </div>
                    </div>

                    @slot('opciones')
                        <div class="d-flex flex-row-reverse">
                            <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancelar &nbsp; <i class="text-light fas fa-times"></i> </a>
                            <a id="guardarAprobacion" type="button" onclick="MakeRequestData('{{ route('aprobacion-agregar.solicitud') }}', '', true, '', 'POST', 1,'#formAgregarAprobacion', true)" class="btn btn-primary mx-4">
                                Agregar solicitud
                                &nbsp;
                                <i class="text-light fas fa-save"></i>
                            </a>
                        </div>
                    @endslot
                </form>
            </div>
        </div>
    @endslot
    </x-modal-card>
