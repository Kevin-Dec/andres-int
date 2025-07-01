@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'ASISTENTE VIRTUAL')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header sticky-top bg-white" id="fixed-header">
            <h3 class="card-title">CHATBOT</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div hidden id="buscador">
                        <div class="me-3">

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="tab-pane fade show active" id="chatbot" role="tabpanel" aria-labelledby="chatbot">
            <div class="col-12">
                <iframe src="https://usea.ambiente.gob.sv/aiagents/category/" style="width:100%; height:510px;" frameborder="0"></iframe>
            </div>
        </div>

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
