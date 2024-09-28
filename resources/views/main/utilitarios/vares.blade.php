@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VISUALIZADOR PTARs DE AGUAS RESIDUALES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalle"></div>
        <div class="card-header sticky-top bg-white" id="fixed-header">
            <h3 class="card-title">VARES/DSH</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div hidden id="buscador">
                        <div class="me-3">

                        </div>
                    </div>
                </div>
            </div>

            <ul class="nav nav-tabs sticky-top bg-white" id="tabIndicaciones" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active " style="color : #030F4F ; font-weight: bold" id="manualRioa" data-bs-toggle="tab" data-bs-target="#manualRio" type="button" role="tab" aria-controls="rioa" aria-selected="true">PTARs Aguas residuales ordinarioas</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" style="color : #030F4F ; font-weight: bold" id="manualPrestadores" data-bs-toggle="tab" data-bs-target="#manualPres" type="button" role="tab" aria-controls="prestadores" aria-selected="false">PTARs Aguas residuales especiales</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " style="color : #030F4F ; font-weight: bold" id="cartaDesignacion" data-bs-toggle="tab" data-bs-target="#carta" type="button" role="tab" aria-controls="carta" aria-selected="false">Vertidos</button>
                </li>
              </ul>
        </div>




            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="manualRio" role="tabpanel" aria-labelledby="manualRioa">
                <div class="col-12">
                    <iframe src="https://marnsig.maps.arcgis.com/apps/dashboards/7002779282754e079b99214cac05b23c" style="width:100%; height:1000px;" frameborder="0"></iframe>
                </div>
              </div>
              <div class="tab-pane fade" id="manualPres" role="tabpanel" aria-labelledby="manualPrestadores">
                <div class="col-12">
                    <iframe src="https://marnsig.maps.arcgis.com/apps/dashboards/c8bffdd87def4c1d9809aaf50951c606" style="width:100%; height:1000px;" frameborder="0"></iframe>
                </div>
              </div>
              <div class="tab-pane fade" id="carta" role="tabpanel" aria-labelledby="carta">
                <div class="col-12">
                    <iframe src="https://marnsig.maps.arcgis.com/apps/dashboards/5d5e0c91b4f34907819a98357b42c24f" style="width:100%; height:1000px;" frameborder="0"></iframe>
                </div>
              </div>
            </div>
           <br>
          <strong style="margin-left: 20px">FUENTE : https://vares.ambiente.gob.sv/  =>Visualizador de Aguas Residuales/Dirección General de Seguridad Hídrica (DSH)</strong>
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
