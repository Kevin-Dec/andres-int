@extends('layouts.template')
@section('pretittle', 'Vista de reporte')
@section('tittle', 'REPORTE PROYECTO')

<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">Reporte por fecha y estado</h3>
            <a href="#" onclick="openModal('{{ route('modalfiltrosp') }}', 'GET')"> PROYECTOS</a>
            <div class="ms-auto text-muted" id="filtrador">
                <form method="GET" action="{{ route('reporte-proyectos') }}" name="filtrar">
                    <div class="form-group row row-filters">
                        <div class="col-md-2 text-right">
                            <select name="estado" id="estado" class="form-select">
                                @foreach(trans('user.filters.estadosp') as $value => $text)
                                    <option value="{{ $value }}"{{ request('estado') == $value ? ' selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-dates col-md-3 text-right">
                            <input type="text" class="form-control form-control-sm-3" name="start" id="start" placeholder="Desde" value="{{ request('start') }}">
                        </div>
                        <div class="form-dates col-md-3 text-right">
                            <input type="text" class="form-control form-control-sm-3" name="end" id="end" placeholder="Hasta" value="{{ request('end') }}">
                        </div>
                        <div class="form-group col-md-2">
                            <label class="mt-0"></label>
                            <button type="submit" class="form-control btn btn-danger" id="btnEnviar">Generar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Proyecto</th>
                        <th>Titular</th>
                        <th>Monto</th>
                        <th>Sector</th>
                        <th>Categoria</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @include('main.reporteproyecto.data')
                </tbody>
            </table>
        </div>
    </div>
    
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
