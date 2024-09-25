@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'USUARIOS')
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
    <script>
        $('body').on('input', '#buscar', function() {
            let urlBuscarMisFirmados = '{{ route('usuario.buscador', [0]) }}';
        BuscadorGeneral(urlBuscarMisFirmados, '#UserTable', '#buscar', 13);
        });
    </script>
@endsection
@section('content')
    <div class="col-12">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Visor de usuarios</h3>
                <div class="ms-auto text-muted">
                    <div class="d-flex">
                        <div id="buscador">
                            <div class="me-3">
                                <div class="input-icon">
                                    <input type="text" name="buscar" id="buscar" class="form-control"
                                        placeholder="Buscar...">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if (in_array(4, Session::get('privilegios')))
                            <button type="button"
                                onclick="MakeRequestData('{{ route('usuario.modal') }}', '#modal-content', true, '#modal-used', 'POST',
                                2, '', false, false, ['Id/0', 'Total/@if (count($data_req) == 0) 2 @else 1 @endif','Contenedor/#UserTable'])"
                                class="btn btn-primary d-none d-sm-inline-block">
                                <i class="fas fa-plus"></i>
                                &nbsp;&nbsp;Nuevo
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap" id="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>USUARIO</th>
                            <th>CORREO</th>
                            <th>PERFIL</th>
                            <th>TIPO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody id="UserTable" link="#UserTable" class="contentPager">
                        @include('main.usuario.data-search', ['tipo' => 0])
                    </tbody>
                </table>
            </div>
        </div>
        <x-modal>
            <x-slot name="title">Nuevo</x-slot>
            <x-slot name="mb_data">loading...</x-slot>
        </x-modal>
    @endsection
