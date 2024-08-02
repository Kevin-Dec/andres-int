@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'MENÚ')
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
@endsection
@section('content')

<label for="" hidden class="d-none" id="MenuDAlert">¿Esta seguro que quiere eliminar este menu?</label>

    <div class="col-12">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Visor de menus</h3>
                <div class="ms-auto text-muted">
                    <div class="d-flex">
                        <div id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscar" id="buscar" class="form-control"
                                        placeholder="Buscar..."
                                        onkeyup="Buscador('{{ route('menus.buscador') }}', '#tableMenus', this, event.keyCode)">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="button"
                            onclick="MakeRequestData('{{ route('menus.modal') }}', '#modal-content', true, '#modal-used', 'POST',
                                 2, '', false, false, ['Id/0','Total/0','Accion/2','Contenedor/#tableMenus'])"
                            class="btn btn-primary d-none d-sm-inline-block">
                            <i class="fas fa-plus"></i>
                            &nbsp;&nbsp;Nuevo
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap" id="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>MENU ETIQUETA</th>
                            <th>MENU PADRE</th>
                            <th>TIPO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody class="contentPager" id="tableMenus" link="#tableMenus">
                        @include('main.menu.buscar')
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
