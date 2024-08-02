@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PROGRAMACIONES')
@section("scripts")
    <script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
    <script>
           
            $('body').on('change', '.item-busqueda-programacion', function(){
                
                 let respuesta = $(this).val();

                    if(respuesta == '' ||  $('#fechaInicio').val() == ''){
                        $('#fecha-dato-inicio').val(0);
                    }else{
                        $('#fecha-dato-inicio').val($('#fechaInicio').val());
                    }


                    if(respuesta == '' ||  $('#fechaFin').val() == ''){
                        $('#fecha-dato-fin').val(0);
                    }else{
                        $('#fecha-dato-fin').val($('#fechaFin').val());
                    }

                let urlBuscarProgramacion = `{{ route('programacion.buscador') }}/${$('#actividadProgramacion').val()}/${$('#fecha-dato-inicio').val()}/${$('#fecha-dato-fin').val()}/${$('#estadoProgramacion').val()}/${$('#grupoEvaluador').val()}`;
                Buscador(urlBuscarProgramacion, '#programacionList', '#buscarProgramacion', 13);

            });

    </script>

    <script>
         function programacion(){
            if( $('#fechaInicio').val() == ''){
                $('#fecha-dato-inicio').val(0);
            }else{
                $('#fecha-dato-inicio').val($('#fechaInicio').val());
            }


            if($('#fechaFin').val() == ''){
                $('#fecha-dato-fin').val(0);
            }else{
                $('#fecha-dato-fin').val($('#fechaFin').val());
            }

            let urlBuscarProgramacion = `{{ route('programacion.exportar-excel') }}/${$('#actividadProgramacion').val()}/${$('#fecha-dato-inicio').val()}/${$('#fecha-dato-fin').val()}/${$('#estadoProgramacion').val()}/${$('#grupoEvaluador').val()}/${$('#buscarProgramacion').val()}`;
           
            let url =`${urlBuscarProgramacion}`
            window.location.href=url;
            //MakeRequestData(urlBuscarProgramacion);



           
        }
    </script>
    
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div id="#detalleProgramacion"></div>
        <div class="card-header">
            <h3 class="card-title">Programación de actividades</h3>
            <div class="ms-auto text-muted">

                <div class="d-flex">
                    <div id="buscadorProgramacion">
                        <div class="me-3">
                            <div class="input-icon">
                                <input type="text" name="buscarProgramacion" id="buscarProgramacion" class="form-control item-busqueda-programacion"
                                    placeholder="Buscar..."
                                    onkeyup="Buscador('{{route('programacion.buscador')}}', '#programacionList', this, event.keyCode)">
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <button  onclick="programacion()"  class="btn btn-success export-info">
                        <i class="fas fa-file-pdf"></i> &nbsp; Exportar a Excel
                    </button>
                </div>
            </div>
        </div>

        <input type="hidden" id="fecha-dato-inicio" hidden>
        <input type="hidden" id="fecha-dato-fin" hidden>

        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table-programacion">
                <thead>
                    <tr>
                        <th>ID PROGRAMACION</th>
                        <th>GRUPO EVALUADOR</th>
                        <th>TECNICO</th>
                        <th>PROYECTO</th>
                        <th>ACTIVIDAD</th>
                        <th>FECHA INICIO</th>
                        <th>FECHA FIN</th>
                        <th>NOTAS</th>
                        <th>ESTADO</th>
                        <th>ACCIONES</th>
                        
                    </tr>

                    <tr>
                       <td></td>
                       <td>
                            <select name="" id="grupoEvaluador" class="form-control item-busqueda-programacion">
                                <option value="0" selected>Todos</option>
                                @foreach ($gruposEvaluadores as $grupos )
                                    <option value="{{$grupos->GRUE_ID}}">{{$grupos->GRUE_NOMBRE}}</option>
                                @endforeach
                    
                            </select>
                       </td>
                       <td></td>
                       <td></td>
                       <td>
                           <select name="" id="actividadProgramacion" class="form-control item-busqueda-programacion">
                                <option value="0" selected>Todos</option>
                                @foreach ($actividades as $prog )
                                    <option value="{{$prog->ID_ACTIVIDAD_PRO}}">{{$prog->ACTIVIDAD}}</option>
                                @endforeach
                    
                            </select>
                       </td>
                       <td>
                         <input type="date" name="" class="form-control item-busqueda-programacion" id="fechaInicio">
                       </td>
                       <td>
                         <input type="date" name="" class="form-control item-busqueda-programacion" id="fechaFin">
                       </td>
                       <td></td>
                       <td>
                          <select name="" id="estadoProgramacion" class="form-control item-busqueda-programacion">
                            <option value="0" selected>Todos</option>
                                @foreach ($estadosProgramaciones as $prog )
                                    <option value="{{$prog->ID_ESTADO_PROG}}">{{$prog->ESTADO}}</option>
                                @endforeach
                          </select>
                       </td>
                    
                    </tr>

                </thead>
                <tbody id="programacionList" class="contentPagerProgramacion" link="#programacionList" >
                   @include('main.programacion.data')
                </tbody>
            </table>
        </div>
    </div>

@endsection


