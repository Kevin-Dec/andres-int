
<x-modal-card>

    @slot('titulo')
        Configurar observación
    @endslot

    @slot('body')

        <form id="form_observacion_conf" method="POST" action="{{route('proyectos-observacion-saveConfig')}}" novalidate>
            <div class="row px-0 ">

                @csrf
                <input type="hidden" type="text" class="form-control"  name="OBSE_ID" id="OBSE_ID" value="{{$observacion->OBSE_ID}}" />

                <div class="col-12 px-0">
                    <div class="card p-3">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 row">
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Elaborado</label>
                                    <select class="form-select" name="elaborado" id="elaborado"  >
                                            <option value="0"  {{ $observacion->OBSE_ELABORADO == 0 || $observacion->OBSE_ELABORADO == null ? 'selected' : '' }} >No elaborado</option>
                                            <option value="1"  {{ $observacion->OBSE_ELABORADO == 1 ? 'selected' : '' }} >Elaborado</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Estado documento</label>
                                    <select class="form-select" name="estdDoc" id="estdDoc"  >
                                        @foreach ($estadoDocumentos as $estado)
                                              @if ($estado->ESTD_ID == $observacion->ESTD_ID)
                                                  <option value="{{ $estado->ESTD_ID }}" selected>{{$estado->ESTD_NOMBRE}}</option>
                                              @else
                                                  <option value="{{ $estado->ESTD_ID }}">{{$estado->ESTD_NOMBRE}}</option>
                                              @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 row">
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Activo</label>
                                    <select class="form-select" name="activo" id="activo"  >
                                            <option value="0"  {{$observacion->OBSE_ACTIVO == 0  || $observacion->OBSE_ACTIVO == null ? 'selected' : ''}} >Inactivo</option>
                                            <option value="1" {{$observacion->OBSE_ACTIVO == 1 ? 'selected' : ''}}  >Activo</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-sm-6 col-md-6">
                                    <label class="form-label">Correspondencia</label>
                                    <input type="text"  class="form-control"  name="correspondencia" id="correspondencia" value="{{$observacion->COD_CORRESPONDENCIA}}"/>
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
        </form>

    @endslot

    @slot('opciones')

    @endslot

</x-modal-card>

<script type="text/javascript">

$('#form_observacion_conf').on('submit', function (e) {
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
