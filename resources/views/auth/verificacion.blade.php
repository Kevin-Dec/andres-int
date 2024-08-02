@extends('layouts.template_log')
@section('content')
    <div class="flex-fill d-flex flex-column justify-content-center py-4">
    <div class="container-tight py-6">
        <form class="card card-md" action="{{ route('usuario.codigo-verificar') }}" method="POST" >
            @csrf

                <div class="card-body">

                    @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                    @endif

                    @if ($errors->any())
                    <x-alert tipo="danger" :mensaje="$errors"></x-alert>
                @endif

                <div class="text-center mb-2">
                    <a href="."><img src="{{ asset('images/icono2.png') }}" height="auto" alt=""></a>
                </div>
                <h1 class="text-center mt-1">{{ __('Autenticación multifactor') }}</h1>
                <h2 class="text-center mt-1">{{ __('Código de verificación') }}</h2>
                <div class="text-center mb-2">
                    <i class="fa fa-envelope fa-5x" aria-hidden="true"></i>
                </div>

                <div class="mb-3">
                    <label hidden for="confirmacion" class="form-label">Autenticación multifactor</label>
                    <label hidden for="confirmacion" class="form-label">Código de verificación</label>
                    <input type="text" name="confirmacion" id='confirmacion' class="form-control @error('confirmacion') is-invalid @enderror" autofocus required ></br>
                    <i>Un código de verificación ha sido enviado a tu correo electrónico institucional.</i>

                    @error('verificacion')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                                    </span>
                    @enderror
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn w-100" style="background:#41495c; color: #FFF">Siguiente</button>
                </div>
            </div>
        </form>
    </div>
    </div>

@endsection

