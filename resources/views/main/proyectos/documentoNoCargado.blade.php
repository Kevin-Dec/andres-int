@extends('layouts.template_log')


@section('content')
    <div class="col-xl-6 col-md-8 col-sm-12 m-auto p-3 mt-5" style="justify-content: center">

            <div class="card-body" style="background-color:  white; border: 1px gray; box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.2); ">

                    <div class="text-center mb-2">
                        <div class="d-flex aling-items-center">

                            <div class="justify-content-start m-auto">
                                <h1 class="mt-1">Sistema de evaluación ambiental</h1>
                                <img src="https://documentos-varios.s3.amazonaws.com/sea/info.png" style="height: 120px;width: 120px" class="justify-content-center">

                                <h2>Estimado usuario</h2>
                            </div>

                            <img hidden src="{{ asset('images/icono2.png') }}" style="height: 80px;width: 80px" alt="" class="justify-content-end">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Estamos en proceso de carga del documento digital en linea, por favor consulta mas tarde...</label>
                        </div>

                    </div>

        </div>

    </div>

@endsection
