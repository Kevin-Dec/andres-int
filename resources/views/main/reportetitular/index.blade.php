@extends('layouts.template')
@section('pretittle', 'Vista de reporte')
@section('tittle', 'REPORTE TITULARES')
<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>

@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Reporte por fecha y estado</h3>
            <a href="#" onclick="openModal('{{ route('modalfiltrost') }}', 'GET')"> TITULARES</a>
            <div class="ms-auto text-muted">
                <form method="GET" action="{{ route('reportetitulares.index') }}" id="Formfecha">
                    <div class="form-group row row-filters">
                        <div class="col-md-4 text-right">
                            <select name="estado" id="estado" class="form-select">
                                @foreach(trans('user.filters.estados') as $value => $text)
                                    <option value="{{ $value }}"{{ request('estado') == $value ? ' selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-dates col-md-3 text-right">
                            <input type="text" class="form-control form-control-sm-3" name="from" id="from" placeholder="Desde" value="{{ request('from') }}">
                        </div>
                        <div class="form-dates col-md-3 text-right">
                            <input type="text" class="form-control form-control-sm-3" name="to" id="to" placeholder="Hasta" value="{{ request('to') }}">
                        </div>
                        <div class="form-group col-md-2 text-right">
                            <button type="submit" class="form-control btn btn-danger" id="filtrar">Generar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if ($data_req->isNotEmpty())
        <div class="table-responsive" id="agregar_registros">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nombre Titular</th>
                        <th>Documento<br> de Identidad</th>
                        <th>Dirección</th>
                        <th>Contacto</th>
                        <th>Creado el</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                        @include('main.reportetitular.data')
                </tbody>
            </table>
        </div>
        @else
            <tr><td colspan="6"><h4 class="text-muted text-center mt-3">No se encontraron registros</h4></td></tr>
        @endif
    </div>
    <x-modal>
        <x-slot name="title">Titulares</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection