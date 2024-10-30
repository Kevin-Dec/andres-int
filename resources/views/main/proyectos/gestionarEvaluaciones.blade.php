
<x-modal-card>

    @slot('titulo')
        Gestionar evaluaciones
    @endslot

    @slot('body')
          <div class="row">

            <div class="col-xl-3 col-md-12 col-sm-12 mb-4">
                <h4 class="title" id="ListaSecciones">Listado de evaluaciones</h4>
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">

                    @foreach($evaluaciones as $key => $item)

                            <a class="nav-link pregSection @if($item->EVAL_ACTIVO == 1) active @endif" id="{{ $item->EVAL_ID }}" data-toggle="pill" onclick="obtenerEvaluacion({{$item->EVAL_ID}},1)"
                                role="tab" aria-controls="{{ $item->EVAL_ID }}" aria-selected="true">

                                @if($item->CATE_ID == 1)
                                    N1 &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 7)
                                    N2 &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 3)
                                    N3 &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 4)
                                    NV &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 5)
                                    MODF &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 6)
                                    RR &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @elseif($item->CATE_ID == 8)
                                    AUDIT &nbsp;  @if ($item->EVAL_ACTIVO == 1) <span class="badge bg-success heartBeat">activo</span> @endif
                                @endif
                            </a>

                    @endforeach
                </div>
            </div>

            @csrf
            <div class="col-xl-9 col-md-12 col-sm-12">
                <div class="tab-content" id="evals">
                    <p hidden id="evalActiva">{{Session::get('EvalActual')->EVAL_ID}}</p>
                    <input hidden id="activo" name= "activo"></input>
                    <div class="card card-body">
                        <div class="col-12"  >
                            <form id="formEvaluacion" action="{{ route('info-evaluacion.save') }}" method="POST">
                                <div class="row">
                                    @csrf
                                    <div class="col-sm-12 col-md-12">
                                        <input hidden  type="text"  class="form-control"  name="idEvaluacion" id="idEvaluacion" value="{{$item->EVAL_ID}}"/>
                                        <div class="mb-3">
                                            <label class="form-label">Actividad:</label>
                                            <select class="selectBusqueda form-select" name="actividad" id="actividad" style="width: 100%" required>
                                                @foreach ($actividades as $actividad)
                                                    <option value="{{ $actividad->ACTI_ID }}">{{$actividad->ACTI_NOMBRE}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">ID Evaluación</label>
                                            <input type="text"  class="form-control"  name="eval" id="eval" disabled value="{{$item->EVAL_ID}}"/>
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Actividad actual:</label>
                                            <select class="form-select" name="actividadSeleccion" id="actividadSeleccion" disabled style="width: 100%; background-color:rgb(20, 121, 124);color:white" >
                                                @foreach ($actividades as $acti)
                                                    <option value="{{ $acti->ACTI_ID }}">{{$acti->ACTI_NOMBRE}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Fecha Categorización</label>
                                            <input type="text"  class="form-control"  name="fcate" id="fcate" required disabled/>
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Tipo respuesta: </label>
                                            <input class="form-control"  type="text" name="tipoRes" id="tipoRes" />
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Numero de aprobación:</label>
                                            <input class="form-control"  type="text" name="nAprob" id="nAprob" />
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Año aprobación:</label>
                                            <input class="form-control"  type="text" name="anioAprob" id="anioAprob" />
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Elaborado:</label>
                                            <select class="form-select" name="elaborado" id="elaborado" style="width: 100%" required>
                                                <option value="2" {{$item->EVAL_ELABORADO == 2  || $item->EVAL_ELABORADO == null ? 'selected' : ''}}>Sin seleccionar</option>
                                                <option value="1" {{$item->EVAL_ELABORADO == 1   ? 'selected' : ''}}>SI</option>
                                                <option value="0" {{$item->EVAL_ELABORADO == 0   ? 'selected' : ''}}>NO</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Estado documento:</label>
                                            <select class="form-select" name="estadoDoc" id="estadoDoc" style="width: 100%" required>
                                                <option value="0"  {{$item->ESTD_ID == 0  || $item->ESTD_ID == null ? 'selected' : ''}}>Sin seleccionar</option>
                                                <option value="1" {{$item->ESTD_ID == 1 ? 'selected' : ''}}>En elaboración</option>
                                                <option value="2" {{$item->ESTD_ID == 2 ? 'selected' : ''}}>Elaborado</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Correspondencia:</label>
                                            <input class="form-control"  type="text" name="correspondencia" id="correspondencia"/>
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">Respuesta aprobación:</label>
                                            <input class="form-control"  type="text" name="respuestaAprob" id="respuestaAprob"/>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-12 row">
                                        <div class="mb-3 col-sm-6 col-md-6">
                                            <label class="form-label">ID Categoría:</label>
                                            <input class="form-control"  type="text" name="idCate" id="idCate" value="{{$item->CATE_ID}}" />
                                        </div>
                                        <div class="mb-3 col-sm-6 col-md-6" id="activarEvaluacion" style="display:none">
                                            <label class="form-label">Acciones</label>
                                            <button
                                                class="btn btn-secondary mb-2 heartBeat" onclick="activarEvaluacion()"  type="button"
                                                data-target="" aria-expanded="false"
                                                aria-controls="">
                                                Activar evaluación &nbsp;
                                            </button>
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
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('opciones')
        <button class="btn btn-danger"  data-bs-dismiss="modal">
            <i class="fas fa-times"></i> &nbsp; &nbsp; Cancelar
        </button>
    @endslot

</x-modal-card>

<script type="text/javascript">
    $(document).ready(function() {
        $('.selectBusqueda').select2({});
        var evalAct = document.getElementById('evalActiva').textContent;
        obtenerEvaluacion(evalAct,0);
        var valorActivo = document.getElementById('activo').value;
        console.log(valorActivo);
        //verificarActivo();
    });






    function verificarActivo() {
        var btnEnviarDatos = document.getElementById('enviarDatos');
        var divEvaluacion = document.getElementById('activarEvaluacion');

            var valorActivo = document.getElementById('activo').value;

            if (valorActivo == 1) {
                btnEnviarDatos.style.display = 'block';
                divEvaluacion.style.display = 'none';
            } else if (valorActivo == 0) {
                btnEnviarDatos.style.display = 'none';
                divEvaluacion.style.display = 'block';

            }

    }


    function obtenerEvaluacion(evaluacion,cargar) {
        if(cargar == 1) {
            LoadingAlert();
        }



        // variables
        var actividad = document.getElementById('actividad');
        var fechaCategorizacion = document.getElementById('fcate');
        var tipoRespuesta = document.getElementById('tipoRes');
        var numeroAprobacion = document.getElementById('nAprob');
        var anioAprobacion = document.getElementById('anioAprob');
        var elaborado = document.getElementById('elaborado');
        var estadoDocumento = document.getElementById('estadoDoc');
        var correspondencia = document.getElementById('correspondencia');
        var respuestaAprobacion = document.getElementById('respuestaAprob');
        var idEvaluacion = document.getElementById('idEvaluacion');
        var seleccionActi = document.getElementById('actividadSeleccion');
        var setEval = document.getElementById('eval');
        var categorizacion = document.getElementById('idCate');
        var activo = document.getElementById('activo');


        $.ajax({
            type: "GET",
            url: '{{ route("info.evaluacion") }}' + '/' + evaluacion,
            success: function(response) {
                Alerts.close();
                actividad.value = response.ACTI_ID;
                seleccionActi.value = response.ACTI_ID;
                fechaCategorizacion.value  = response.EVAL_FECHACATEGORIZACION;
                tipoRespuesta.value = response.TIPR_ID;
                numeroAprobacion.value = response.EVAL_NUMEROAPROBACION;
                anioAprobacion.value = response.EVAL_ANIOAPROB;
                correspondencia.value = response.COD_CORRESPONDENCIA;
                respuestaAprobacion.value = response.EVAL_RESPUESTAAPROBACION;
                idEvaluacion.value = response.EVAL_ID;
                setEval.value = response.EVAL_ID;
                categorizacion.value = response.CATE_ID;
                activo.value = response.EVAL_ACTIVO;

                verificarActivo();

                if(response.EVAL_ELABORADO == null) {
                    elaborado.value = 2;
                }

                if(estadoDocumento.value == null) {
                    estadoDocumento.value = 2;
                }

            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    $('#formEvaluacion').on('submit', function (e) {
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

    function activarEvaluacion() {
               LoadingAlert();
               const _data = $('#formEvaluacion').serialize();
               $.ajax({
                    url: '{{route('info-evaluacion.save-active')}}',
                    type: 'POST',
                    data: _data,
                    async: true,
                    success: function (response) {
                        Alerts.close();
                        Swal.fire({
                            title: '¡Bien hecho!',
                            text: 'La evaluación ha sido activada exitosamente!',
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

    }

</script>

