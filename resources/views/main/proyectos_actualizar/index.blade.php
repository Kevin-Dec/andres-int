@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'PROYECTOS PARA ACTUALIZAR')

@section('content')
    @csrf

    <x-table>

        @slot('accionBuscar')
            onkeyup="Buscador('{{route('proyectosactualizar.buscar')}}', '#tblProyectos', this, event.keyCode)"
        @endslot

        @slot('header')
            <th>ACCIONES</th>
            <th>IDENTIFICADOR</th>
            <th>PROYECTO</th>
            <th>TITULAR</th>
            <th>FECHA INGRESO</th>
            <th>CATEGORIA</th>
            <th>TÉCNICO</th>
            <th>FECHA ACTIVIDAD SEGUN SISTEMA</th>
            <th>ACTIVIDAD SEGUN SISTEMA</th>
            <th>SITUACIÓN ACTUAL</th>
            <th>PROXIMO PASO</th>
            <th>FECHA PROXIMO PASO</th>
            <th>PROXIMO PROGRAMA VISITA</th>
            <th>COMENTARIOS</th>
            <th>ACTIVO</th>
        @endslot

        @slot('idTabla')
            tblProyectos
        @endslot

        @slot('body')
            @include('main.proyectos_actualizar.data')
        @endslot

    </x-table>


@endsection
