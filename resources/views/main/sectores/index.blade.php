@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'SECTORES')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Visor de sectores</h3>
                <div class="ms-auto text-muted">
                    <div class="d-flex">
                        <div  id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscar" id="buscar" class="form-control"
                                        placeholder="Buscar..."
                                        onkeyup="Buscador('{{ route('sector.buscador') }}', '#sectores', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <a  class="btn btn-primary d-none d-sm-inline-block" id="nuevo"
                            onclick="openModal('{{route('sector.editarp')}}', 'POST', 'Id/0','Total/0','Accion/2','Contenedor/SectoresTable')">
                                <i class="fas fa-plus"></i>
                                &nbsp;&nbsp;Nuevo
                        </a>
                    </div>
                </div>
            </div>
            <div link="#sectores" id="sectores" class="contentPager">
                @include('main.sectores.data-search')
            </div>
        </div>
    </div>
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
