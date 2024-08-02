@extends('layouts.template_log')


@section('content')
    <div class="col-xl-6 col-md-8 col-sm-12 m-auto p-3 mt-5" style="justify-content: center">

            <div class="card-body" style="background-color:  white; border: 1px gray; box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.2); ">

                    <div class="text-center mb-2">
                        <div class="d-flex aling-items-center">

                            <div class="justify-content-start m-auto">
                                <h1 class="mt-1">Sistema de evaluación ambiental</h1>

                                <img src="https://documentos-varios.s3.amazonaws.com/sea/iconoCheck.png" style="height: 120px;width: 120px" class="justify-content-center">
                                <img src="https://documentos-varios.s3.amazonaws.com/sea/logo_white.png" style="height: 100px;width: 180px" alt="" class="justify-content-end">


                                <h2>Datos del proyecto</h2>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong> Nombre del proyecto:  </strong> {{ $datosProyecto->PROY_NOMBRE }} </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Identificador: </strong> {{ $datosProyecto->PROY_INICIALIDENTIFICADOR }}{{ $datosProyecto->PROY_IDENTIFICADOR }}-{{ $datosProyecto->PROY_ANIOIDENTIFICADOR}}</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Titular: </strong> {{ $datosTitular->TITU_NOMBRE }} </label>
                        </div>

                        @if (is_null($tipoRespuesta))
                            <div class="mb-3">
                                <label class="form-label"><strong>Documento:  </strong>Esperando emisión</label>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label"><strong>Documento:  </strong> {{ $tipoRespuesta->TIPR_RESPUESTA }} </label>
                            </div>
                        @endif


                        @if(is_null($datosEvaluacion->EVAL_FECHAAPROBACION))
                            <div class="mb-3">
                                <label class="form-label"><strong>Fecha de Emisión de documento: </strong> Esperando emisión </label>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label"><strong>Fecha de Emisión de documento: </strong> {{ $datosEvaluacion->EVAL_FECHAAPROBACION }} </label>
                            </div>
                        @endif


                        <div class="mb-3">
                            <a href="{{ $urlDocumento }}" target="_blank" class="btn colorSea text-white">Ver documento</a>
                        </div>

                    </div>

        </div>

    </div>

@endsection
