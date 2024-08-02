@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PREGUNTAS')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')

<style>
    .fabb {
  width: 45px;
  height: 45px;
  background-color: #007bff;
  border-radius: 50%;
  box-shadow: 0 6px 10px 0 #666;
  transition: all 0.1s ease-in-out;
        z-index: 5;

  color: white;
  text-align: center;
  line-height: 45px;

  position: fixed;
  right: 30px;
  bottom: 30px;
}

</style>

<a class="fabb text-white" href="#ListaSecciones">
    <i class="fas fa-arrow-up" style="font-size: 1em" for="fab"></i>
</a>

<div class="card">
    <div class="card-body">

        <div class="row">

            <div class="col-xl-3 col-md-12 col-sm-12 mb-4">
                <h4 class="title" id="ListaSecciones">Listado de secciones</h4>
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">

                    @foreach($data as $key => $item)

                            <a class="nav-link pregSection @if($item->activa == 1) active @endif" id="{{ $item->codigo }}-tab" data-toggle="pill" href="#{{ $item->codigo }}"
                                role="tab" aria-controls="{{ $item->codigo }}" aria-selected="true">{{ $item->titulo }}</a>

                    @endforeach
                </div>
            </div>

            @csrf
            <div class="col-xl-9 col-md-12 col-sm-12">
                <div class="tab-content" id="v-pills-tabContent">
                    <div class="accordion" id="accordion-example">
                        @foreach($data as $key => $item)
                        <div class="tab-pane itemSector  {{ $item->activa === 1 ? 'd-block' : 'd-none'}}" id="{{ $item->codigo }}" role="tabpanel" aria-labelledby="{{ $item->codigo }}-tab">
                            @foreach($item->subCategoria as $key => $sector)
                            <!-- Lista de sectores -->

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-1">
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-between ">

                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $sector->codigo }}" aria-expanded="false"
                                                    onclick="setDataPreguntas( '{{ route('preguntas-sector') }}', {{$item->idPregunta}}, {{$sector->idPregunta}}, '{{ $sector->codigo }}' )">
                                                {{ $sector->titulo }}
                                            </button>

                                            <a onclick="MakeRequestData('{{route('preguntas.editar', 0)}}', '#modal-content', true, '#modal-used', 'POST',
                                                    2, '', false, false, ['idsecc/{{$item->idPregunta}}', 'idsect/{{$sector->idPregunta}}', 'contenedor/#tbody-preguntas-{{$sector->idPregunta}}-{{$item->idPregunta}}'])" class="btn "
                                                 data-toggle='tooltip' title="Nueva pregunta de sector">
                                                  <i class="text-success fas fa-plus"></i></a>
                                        </div>
                                    </div>
                                </h2>

                                <div id="{{ $sector->codigo }}" class=" collapse" data-bs-parent="#accordion-example" style="">
                                    <div class="accordion-body p-0">
                                        <div class="card">
                                            <div id="preguntas_seccion_{{ $sector->codigo }}"></div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            @endforeach
                        </div>
                        @endforeach


                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

    <script>
        $(document).ready(function(){

            $('.pregSection').on('click', function(event){
                $('.itemSector').addClass('d-none');
                $('#' + $(this).attr('aria-controls')).removeClass('d-none');
            });
        });
    </script>

@endsection

