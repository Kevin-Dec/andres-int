@extends('layouts.template')
@section('tittle', 'INICIO')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
<div class="row row-cards">
  <x-small-card bg="blue" icon="list">
    @slot('title')
    <a class="font-weight-bold " style="text-decoration:none; color:#262E3C" href="{{ route('proyectos') }}" >
      {{ $project_count}} Proyectos
    </a>
    @endslot
    @slot('detail') {{ $estado_proyecto }} verificaciones pendientes @endslot
  </x-small-card>

  <x-small-card bg="green" icon="user">
    @slot('title')
    <a class="font-weight-bold " style="text-decoration:none; color:#262E3C" href="{{ route('usuario') }}" >
      {{ $user_count }}  Usuarios
    </a>
    @endslot
    @slot('detail') {{ $estado_user }} usuarios conectados @endslot
  </x-small-card>

  <x-small-card bg="red" icon="list">
    @slot('title')
    <a class="font-weight-bold " style="text-decoration:none; color:#262E3C"
    href="{{route('tecnicos')}}">
      {{ $cantidadTecnico }}  Técnicos
    </a>
    @endslot
    @slot('detail') {{ $estadoTecnico }} Técnicos activos @endslot
  </x-small-card>

  <x-small-card bg="yellow" icon="user">
    @slot('title') <a class="font-weight-bold " style="text-decoration:none; color:#262E3C"
    href="{{route('prestadores')}}">
      {{ $cantidadPres }} Prestadores
    </a> @endslot
    @slot('detail') {{ $prestVencidos }} Prestadores vencidos @endslot
  </x-small-card>

  <div class="container">
    <div class="row">
      <div class="col-sm-8">
        <div class="card">
          <div class="table-responsive">
            <table class="table card-table table-vcenter" id="data-table">
              <thead>
                <tr>
                  <th class="thinicio" style="background: white;">
                    <h3 class="font-weight-bold my-0 py-0" style="color: #727272;">ESTADOS DE PROYECTOS</h3>
                  </th>
                  <th style="background: white;">
                    <img class="m-2" src="{{ asset('images/N1.png') }}" width="auto" height="45" alt="Tabler">
                    <br><img src="{{ asset('images/TXT1.png') }}" width="auto" height="24" alt="Tabler">
                  </th>
                  <th style="background: white;">
                    <img class="m-2"  src="{{ asset('images/N2.png') }}" width="auto" height="45" alt="Tabler" class="">
                    <br><img src="{{ asset('images/TXT2.png') }}" width="auto" height="24" alt="Tabler" class="">
                  </th>
                  <th style="background: white;">
                    <img class="m-2"  src="{{ asset('images/N3.png') }}" width="auto" height="45" alt="Tabler" class="">
                    <br><img src="{{ asset('images/TXT3.png') }}" width="auto" height="26" alt="Tabler" class="">
                  </th>
                </tr>
              </thead>
              <tbody>
                @include('main.inicio.data')
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-sm-4" style="background: white;">
        <div class="row" style="background: white;">
          <div class="col-sm-1">
          </div>
          <div class="col-sm-1">
          </div>
          <div class="col-sm-9 ml-10">
            <h4 class="font-weight-bold my-0 py-0 text-center pb-1 pt-1" style="color: #465356; text-aling: center" class="mt-2">CATEGORIZACIÓN ULTIMOS 6 MESES</h4>
            <canvas id="pie-chart" width="100" height="100" style="background: white;"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container mt-3">
    <div class="row">
      <div class="col-sm-6">
        <h4 class="font-weight-bold my-0 py-0 text-center pb-1 pt-1" style="color: #465356; background: white;" class="mt-2">PROYECTOS ULTIMOS 6 MESES</h4>
        <canvas id="containe" width="800" height="450" style="background: white;"></canvas>
      </div>
      <div class="col-sm-6" style="background: white">
        <h4 class="font-weight-bold my-0 py-0 text-center pb-1 pt-1" style="color: #465356; text-aling: center" class="mt-2">USUARIOS ULTIMOS 6 MESES</h4>
        <canvas id="container" width="800" height="450" style="background: white"></canvas>
      </div>
    </div>
  </div>
</div>
<x-modal>
  <x-slot name="title">Nuevo</x-slot>
  <x-slot name="mb_data">loading...</x-slot>
</x-modal>
<script>
  var N1 = <?php echo json_encode($N1) ?>;
  var N2 = <?php echo json_encode($N2) ?>;
  var N3 = <?php echo json_encode($N3) ?>;

  new Chart(document.getElementById("pie-chart"), {
    type: 'pie',
      data: {
        labels: ["N1", "N2", "N3"],
        datasets: [{
          backgroundColor: ["#3cba9f","#EA6A14","#D63939"],
          data: [N1,N2,N3]
        }]
      },
      options: {
        title: {
          display: true,
        }
      }
  });


  var datos = <?php echo json_encode($datos) ?>;

  new Chart(document.getElementById("container"), {
    type: 'line',
    data: {
      labels: [],
      datasets: [
        {
          label: "USUARIOS",
          backgroundColor: ["#D33154", "#859900","#2AA18B","#CB4B25","#AA0102", "#F1CE04"],
          data: datos
        }
      ]
    },
    options: {
      legend: { display: true },
      title: {
        display: true,
      }
    }
  });


  var dato = <?php echo json_encode($dato) ?>;

  new Chart(document.getElementById("containe"), {
    type: 'bar',
    data: {
      labels: [],
      datasets: [
        {
          label: "PROYECTOS",
          backgroundColor: ["#F59F00", "#8e5ea2","#1AA160","#0051B4","#FF5252", "#8B5384"],
          data: dato
        }
      ]
    },

    options: {
      legend: { display: false },
      title: {
        display: true,
        text: 'Usuarios ultimos 8 meses'
      }
    }
  });
</script>
@endsection
