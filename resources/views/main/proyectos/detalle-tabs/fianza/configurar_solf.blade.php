
<x-modal-card>

    @slot('titulo')
        Configurar documentos
    @endslot

    @slot('body')

        <form id="form_solf_conf" method="POST" action="{{route('proyecto-solf.save-configurar')}}" novalidate>
            <div class="row px-0 ">

                @csrf
                <input type="hidden" type="text" class="form-control"  name="SOLF_ID" id="SOLF_ID" value="{{$fianza->SOLF_ID}}" />

                <div class="col-12 px-0">
                    <div class="card p-3">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 row">
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Estado documento</label>
                                    <select class="form-select" name="ESTD_ID" id="ESTD_ID">
                                        @foreach ($estadoDocumentos as $estado)
                                              @if ($estado->ESTD_ID == $fianza->ESTD_ID)
                                                  <option value="{{ $estado->ESTD_ID }}" selected>{{$estado->ESTD_NOMBRE}}</option>
                                              @else
                                                  <option value="{{ $estado->ESTD_ID }}">{{$estado->ESTD_NOMBRE}}</option>
                                              @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Correspondencia</label>
                                    <input type="text"  class="form-control"  name="COD_CORRESPONDENCIA" id="COD_CORRESPONDENCIA" value="{{$fianza->COD_CORRESPONDENCIA}}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 row">
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Activo</label>
                                    <select class="form-select" name="SOLF_ACTIVO" id="SOLF_ACTIVO" >
                                            <option value="0" {{$fianza->SOLF_ACTIVO == 0  || $fianza->SOLF_ACTIVO == null ? 'selected' : ''}}>Inactivo</option>
                                            <option value="1" {{$fianza->SOLF_ACTIVO == 1 ? 'selected' : ''}}>Activo</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-auto">
                                <button
                                    class="btn btn-success mb-2" id="enviarDatos" type="submit"
                                    data-target="" aria-expanded="false"
                                    aria-controls="" >
                                    Guardar &nbsp; <i class="fas fa-save"></i>
                                </button>
                                <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
                                    Cancelar &nbsp; <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            @slot('opciones')

            @endslot

        </form>

    @endslot



</x-modal-card>

<script type="text/javascript">

$('#form_solf_conf').on('submit', function (e) {
                e.preventDefault();

                const _data = $(this).serialize();
                const url = $(this).attr('action');
                LoadingAlert();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: _data,
                    async: true,
                    success: function (response) {
                        Alerts.close();
                        Swal.fire({
                            title: '¡Bien hecho!',
                            text: '¡Cambios de configuración efectuados correctamente!',
                            icon: 'success'
                        });

                        location.reload();

                    },
                    error: function (error) {
                        Alerts.close();

                        Swal.fire({
                            title: '¡Error!',
                            text: '¡Existe un problema al cambiar tu contraseña!',
                            icon: 'error'
                        });

                    }
                });

    });

</script>
