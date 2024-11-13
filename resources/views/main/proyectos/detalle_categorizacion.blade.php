@extends('layouts.template')
@section('pretittle')
<div class="col-sm-12 col-md-2">
    <a href="{{route('proyectos.detalle', [$Proyecto->PROY_ID])}}" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>
</div>
@endsection
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')



<div class="card shadow" style="min-height: 150px;">
    <div class="col-12 row p-3">
        <h2><b>Descripción del proyecto</b></h2>
    </div>
    <div class="row m-3 mt-0 mb-2">
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Nombre proyecto</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Sector</b></div>
            <div class="col-12 small">{{$Proyecto->SECT_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Monto</b></div>
            <div class="col-12 small">$ {{$Proyecto->PROY_MONTO}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Departamento</b></div>
            <div class="col-12 small">{{$Proyecto->DEPA_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Municipio</b></div>
            <div class="col-12 small">{{$Proyecto->MUNI_NOMBRE}}</div>
        </div>
        <div class="col-xl-4 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Dirección</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_DIRECCION}}</div>
        </div>
        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Descripción</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_DESCRIPCION}}</div>
        </div>
        <div class="col-xl-6 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Coordenadas</b></div>
            <div class="col-12 small">{{$Proyecto->PROY_UBICACION}}</div>
        </div>
    </div>
</div>

<div class="card shadow mt-3">
    <iframe src="https://proximity.ambiente.gob.sv/html/mapproximity.php?id={{$Proyecto->PROY_ID}}"  marginwidth="0" frameborder="0" scrolling="auto" marginheight="0" style="width: 100%; height: 700px" name="I1" vspace="0" hspace="0"></iframe>
</div>

<div class="card shadow mt-3">
    <div class="col-12 row m-3 mb-1">
        <div class="col-xl-3 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Respuesta obtenida</b></div>

            <form action="{{route('ver-datos-pdf')}}" method="POST" class="d-flex">
                @csrf
                <input type="hidden" name="IdProyecto" value="{{$Proyecto->PROY_ID}}">
                <button class="btn colorSea text-white" formtarget="_blank">Ver respuesta</button>
            </form>
        </div>
        <div class="col-xl-3 col-md-6 col-sm-12 mb-3 ">
            <div class="col-12 small"><b>Archivo kml</b></div>
            <a class="btn colorSea text-white" target="_blank" href="{{route('generar-kml')}}">Bajar kml</a>
        </div>

        @if(in_array(10, Session::get('privilegios')))
            <div class="col-xl-3 col-md-6 col-sm-12 mb-3">
                <div class="col-12 small"><b>Botón de acción</b></div>
                <button class="btn colorSea text-white"
                onclick="MakeRequestData('{{route('detalle-proyecto-accion', [$Proyecto->PROY_ID, 1])}}', '#modal-content', true, '#modal-used')">
                Aceptar o anular tramites</button>
            </div>
        @endif

        <div class="col-xl-3 col-md-6 col-sm-12 mb-3">
            <div class="col-12 small"><b>Abrir VIGEA</b></div>
            <a class="btn colorSea text-white" target="_blank" href="http://mapas.marn.gob.sv/VIGEA/nepamap.aspx?wherestr={{$Coordenadas}}&searchtype=geom&gtype=polygon&srs=4326">VIGEA</a>
        </div>
    </div>
</div>

<div class="card shadow mt-3 p-3" style="min-height: 150px;">


    @php
        $FormActual = $N3 = $N2 = $NV = 0
    @endphp

    @foreach($Preguntas as $Pregunta)

        @if($FormActual != $Pregunta->SECF_ID)

            @if($FormActual > 0)

                    </tbody>
                </table>
            </div>
            @endif

            <div class="col-12 m-0 p-0 row mt-3 mb-3">
                <h2 class="font-weight-bold">{{$Pregunta->SECF_NOMBRE}}</h2>
                <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
            </div>

            <div class="table-responsive col-12 m-0 p-0 mb-4">
                <table class="table table-bordered col-11" id="dataTable" cellspacing="0">
                    <thead class=" whiteSmoke">
                        <tr>
                            <td class="col-6">Pregunta</td>
                            <td class="col-3">Valor</td>
                            <td class="col-1">N2</td>
                            <td class="col-1">N3</td>
                            <td class="col-1">NV</td>
                        </tr>
                    </thead>
                    <tbody>
        @endif
        <tr>
            @php
                $N2 += $Pregunta->N2;
                $N3 += $Pregunta->N3;
                $NV += $Pregunta->NV;
            @endphp
            <td>{{$Pregunta->PREG_NOMBRE}}</td>
            <td>
                @if ($Pregunta->TIPE_ID == 9)
                    <a href="{{ DocMigrado("/$Proyecto->PROY_ID/CATEGORIZACION/$Pregunta->Valor", $Proyecto->PROY_MIGRADO)  }}"
                        class="" target="_blank">
                        {{$Pregunta->Valor}}
                    </a>
                @else
                {{$Pregunta->Valor}}
                @endif
            </td>
            <td>{{$Pregunta->N2}}</td>
            <td>{{$Pregunta->N3}}</td>
            <td>{{$Pregunta->NV}}</td>
        </tr>


        @php
            $FormActual = $Pregunta->SECF_ID;
        @endphp
    @endforeach
            <tr>
                <td colspan="2" class="text-center"><h2><b>TOTAL</b></h2></td>
                <td><h2>{{$N2}}</h2></td>
                <td><h2>{{$N3}}</h2></td>
                <td><h2>{{$NV}}</h2></td>
            </tr>

            </tbody>
        </table>
    </div>
</div>


@endsection
