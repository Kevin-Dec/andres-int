@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VALIDADOR DOCUMENTOS FIRMADOS ELECTRONICAMENTE')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header sticky-top bg-white" id="fixed-header">
            <h3 class="card-title">VALIDADOR ELECTRONICO</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div hidden id="buscador">
                        <div class="me-3">

                        </div>
                    </div>
                </div>
            </div>

        </div>

            <div class="tab-content" id="myTabContent">
                <div class="col-12">
                    <iframe src="https://e.bcr.gob.sv:8443/es" style="width:100%; height:1000px;" frameborder="0"></iframe>
                </div>
            </div>
           <br>

          <br>
    </div>
@endsection

<script>
    window.addEventListener('scroll', function() {
        var header = document.getElementById('fixed-header');
        var scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 80) {
            header.classList.add('fixed');
        } else {
            header.classList.remove('fixed');
        }
    });

</script>
