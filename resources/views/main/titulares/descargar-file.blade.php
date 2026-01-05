@extends('layouts.template_log')


@section('content')
    <div class="col-xl-6 col-md-8 col-sm-12 m-auto p-3 mt-5">

        <form class="card card-md" autocomplete="off" novalidate id="FormViewDoc">
            @csrf

            <input type="hidden" name="IdDocumento" value="{{ $IdDoc }}">
            <input type="hidden" name="evaluacion" value="{{ $Evaluacion }}">
            <input type="hidden" name="Url" value="{{ $Url }}">
            <input type="hidden" name="mail" value="{{ $Email }}">
            <input type="hidden" name="tipoDocumento" value="{{ $tipo }}">

            <div class="card-body">

                <h1 class="mt-1">Sistema de evaluación ambiental.</h1>

                <div class="text-center mb-2">
                    <div class="d-flex aling-items-center">

                        <div class="justify-content-start m-auto">
                            Favor confirmar de recibido respondiendo este formulario, indicando nombre completo y número de
                            DUI, con el fin de surtir el efecto correspondiente según lo establecido en el Art. 101 de la
                            LPA.
                        </div>

                        <img src="{{ asset('images/icono2.png') }}" height="auto" alt="" class="justify-content-end">
                    </div>
                </div>


                <div class="mb-3">
                    <label class="form-label">Nombre completo:</label>
                    <input type="text" name="nombre" class="form-control " required autofocus>

                </div>

                <div class="mb-2">
                    <label class="form-label">Número de DUI:</label>
                    <div class="input-group input-group-flat">
                        <input type="text" id="dui" name="dui" class="form-control " autocomplete="off" required
                            minlength="10" maxlength="10">
                    </div>

                    <div class="col-12 d-flex justify-content-between mt-3">


                        <div class="justify-content-start">
                            <div class="mb-2">
                                <label class="form-check d-flex justify-content-between">
                                    <div>
                                        <input type="checkbox" required class="form-check-input">
                                        <span class="form-check-label">Confirmar de recibido</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <button type="button" class="btn" style="background:#41495c; color: #FFF"
                            onclick="MakeRequestData('{{ route('ver-doc-request') }}', '', true, '', 'POST', 7, '#FormViewDoc')">Ver
                            documento</button>
                    </div>

                </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#dui').mask('00000000-0', {
                placeholder: '000000000-0'
            });
        });
    </script>
@endsection
