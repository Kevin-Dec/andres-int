@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'Carga de trabajo')


@section("scripts")

    <script src="{{ asset("js/Sortable.min.js") }}" type="text/javascript"></script>
    <script src="{{ asset("js/sortable-jquery.js") }}" type="text/javascript"></script>

    <script>
        $('body').on('click', '.export-info', function(event){

            let url = $(this).attr('url');
            let palabra = $('#lblPalabraBusqueda').html();

            if(palabra != ''){
                url = `${url}/${$palabra}`
            }

            $(this).attr('href', url);
        });
    </script>
@endsection


@section('content')
    @csrf

     <label hidden class="d-none" id="lblPalabraBusqueda">{{$palabra}}</label></td></tr>

    <x-table>

        @slot('accionBuscar')
            onkeyup="$('#lblPalabraBusqueda').html($(this).val()); Buscador('{{route('cargatrabajo.buscar')}}', '#tblCargaTrabajo', this, event.keyCode)"
        @endslot

        @slot('btnAdicionales')
            <a class="btn btn-primary export-info" url="{{route('cargatrabajo.word')}}" href="" target="_blank">
                <i class="fas fa-file-pdf"></i> &nbsp; Exportar a PDF
            </a>
            <a class="btn btn-success export-info" url="{{route('cargatrabajo.excel')}}" href="" target="_blank">
                <i class="fas fa-file-pdf"></i> &nbsp; Exportar a Excel
            </a>
        @endslot

        @slot('header')
            <th>ACCIONES</th>
            <th>PRDX2</th>
            <th>GRUPO TÉCNICO</th>
            <th>TÉCNICO</th>
            <th>DGA/NFA</th>
            <th>NOMBRE DEL PROYECTO</th>
            <th>TITULAR</th>
            <th>CATEGORIZACIÓN</th>
            <th>INSTITUCIÓN INTERESADA</th>
            <th>ESTADO GENERAL ACTUAL</th>
            <th>ACTIVIDAD</th>
            <th>FECHA ACTIVIDAD</th>
            <th>PROXIMO PASO</th>
            <th>FECHA DE ENTREGA PROXIMO PASO</th>
            <th>NOTA (OPCIONAL)</th>
        @endslot

        @slot('idTabla')
            tblCargaTrabajo
        @endslot

        @slot('body')
            @include('main.carga-trabajo.data', ['showbtn' => true])
        @endslot

    </x-table>


@endsection

