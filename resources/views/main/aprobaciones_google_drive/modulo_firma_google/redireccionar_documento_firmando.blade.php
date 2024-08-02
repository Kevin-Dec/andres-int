@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'DOCUMENTO FIRMADO')
@section("scripts")
   <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>

@endsection
@section('content')

<div class="col-12">
    <div class="card">
        <div id="#detalleAprobacion"></div>
        <div class="card-header sticky-top bg-white" id="fixed-firmado">
            <h3 class="card-title">visor de documento firmado digitalmente</h3>
            <div class="ms-auto text-muted">
                <a  href="{{$urlDocumentoFirmado}}" class="btn colorSea text-white"  target="_blank">Descargar</a>
            </div>
        </div>

        <div class="col-12-lg">
            <iframe src="https://docs.google.com/gview?url={{$urlDocumentoFirmado}}&embedded=true" style="width:100%; height:1000px;" frameborder="0"></iframe>
        </div>

    </div>
</div>

@endsection

<script>

    window.addEventListener('scroll', function() {
        var header = document.getElementById('fixed-firmado');
        var scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 100) {
            header.classList.add('fixed');
        } else {
            header.classList.remove('fixed');
        }
    });
</script>






