@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'DOCUMENTOS PEDIENTES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header">
            <h3 class="card-title">Visor de documentos</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div  id="buscador">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text"  name="buscar" id="buscar" class="form-control" placeholder="Buscar..."
                                onkeyup="Buscador('{{ route('aviso_noti.buscar', [$Pagina]) }}', '#DivNotificaciones', this, event.keyCode)">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="DivNotificaciones">

        @include('main.aviso_notificacion.viewlist1')

    </div>
@endsection
