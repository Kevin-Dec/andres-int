@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', $Titulo)
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>

    @if (Session::get('user-info')->USUA_CAMBIO_PASS)
        <script>

            function verPass(item = 'pass') {
                console.log(item);
                var item = document.getElementById(item);
                if (item.type == 'password') {
                    item.type = "text";
                } else {
                    item.type = "password";
                }
            }

            function ChangePass() {
                if($('#pass').val() != $('#rpass').val()){
                    $('#respuesta').html('Las contraseñas no coinciden');
                    return;
                }

                MakeRequestData('{{route('change-pass')}}', '', true, '', 'POST', 3, '#formpass', true);
            }

            Alerts.fire({
                html: $('#contentpass').html(),
                showCloseButton: false,
                showCancelButton: false,
                showConfirmButton: false,
            })


        </script>
    @endif

    <script>

        $('body').on('change', '.item-busqueda', function() {

            let respuesta = $(this).val();

            if(respuesta == ''){
                $('#fecha-dato').val(0);
            }else{
                $('#fecha-dato').val(respuesta);
            }

            let url = `{{ route('proyectos.buscador') }}/${$('#estado').val()}/${$('#actividad').val()}/${$('#fecha-dato').val()}/${$('#categoria').val()}`;
            Buscador(url, '#TBodyProyectos', '#buscar', 13);

        });

        $('body').on('input', '#buscar', function() {

            let respuesta = $(this).val();

            if(respuesta == ''){
                $('#fecha-dato').val(0);
            }else{
                $('#fecha-dato').val(respuesta);
            }
            let urlBuscador = `{{ route('proyectos.buscador') }}/${$('#estado').val()}/${$('#actividad').val()}/${$('#fecha-dato').val()}/${$('#categoria').val()}`;
            BuscadorGeneral(urlBuscador, '#TBodyProyectos', '#buscar', 13);
        });

        $('#contentpass').html('');
    </script>

@endsection
@section('content')

    <div class="d-none" hidden id="contentpass">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Cambio de contraseña</div>
            </div>
            <p style="color: red;"> La contraseña debe tener entre (6-12) caracteres, incluyendo almenos una mayúscula, almenos una minúscula y números, también, incluir cualquiera de estos caracteres especiales <strong>@#$</strong></p>
            <form action="" id="formpass" class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group input-group-flat">
                        <input type="password"  class="form-control"  pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[!%^&*_=+\-]).{6,12}$"  name="pass" id="pass" required>
                        <span class="input-group-text">
                            <button class="btn border-0" type="button"
                            onclick="verPass('pass')"><i class="fas fa-eye"></i></button>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar contraseña</label>
                    <div class="input-group input-group-flat">
                        <input type="password" class="form-control" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?!.*[ !%^&*_=+\-]).{6,12}$"   name="rpass" id="rpass" required>
                        <span class="input-group-text">
                            <button class="btn border-0" type="button"
                            onclick="verPass('rpass')"><i class="fas fa-eye"></i></button>
                        </span>
                    </div>
                </div>

                <div class="text-danger" id="respuesta"></div>
            </form>

            <div class="card-footer text-end">
                <button class="btn colorSea text-white" onclick="ChangePass()">
                    <i class="fas fa-save"></i> &nbsp; Guardar
                </button>
            </div>
        </div>
    </div>

    <div class="col-12">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Visor de proyectos</h3>


                @if (in_array(26, Session::get('privilegios')))
                    <div class="mx-4 d-flex justify-content-center align-items-center">
                        <h3 class="mx-2">Filtrar no asignados</h3>
                        @if (Session::get('NoAsignado'))
                            <button class="btn btn-success mx-3"
                                onclick="MakeRequestData('{{ route('cambiar-noasignados') }}', '', true, '', 'POST', 1, '', true, false,  ['Tipo/0'])">
                                <i class="fas fa-toggle-on"></i></button>
                        @else
                            <button class="btn btn-danger mx-3"
                            onclick="MakeRequestData('{{ route('cambiar-noasignados') }}', '', true, '', 'POST', 1, '', true, false,  ['Tipo/1'])">
                            <i class="fas fa-toggle-off"></i></button>
                        @endif
                    </div>
                @endif

                <div hidden class="mx-4 d-flex justify-content-center align-items-center">
                    <h3 hidden class="mx-2">Filtrar preanalisis</h3>
                    @if (Session::get('preanalisis'))
                        <button hidden class="btn btn-success mx-3"
                            onclick="AppendDataRequest('{{ route('cambiar-preanalisis') }}', 'POST', '', '#TBodyProyectos', 3, 'Tipo/0')"><i
                                class="fas fa-toggle-on"></i></button>
                    @else
                        <button hidden class="btn btn-danger mx-3"
                            onclick="AppendDataRequest('{{ route('cambiar-preanalisis') }}', 'POST', '', '#TBodyProyectos', 3, 'Tipo/1')"><i
                                class="fas fa-toggle-off"></i></button>
                    @endif

                </div>

                @if (in_array(26, Session::get('privilegios')))
                    <div   class="mx-4 d-flex justify-content-center align-items-center">
                        <h3  class="mx-2">Filtrar proyectos DTC</h3>
                        @if (Session::get('filtroVuc'))
                            <button  class="btn btn-success mx-3"
                                onclick="MakeRequestData('{{ route('cambiar-vuc') }}', '', true, '', 'POST', 1, '', true, false,  ['Tipo/0'])">
                                <i class="fas fa-toggle-on"></i></button>
                        @else
                            <button  class="btn btn-danger mx-3"
                            onclick="MakeRequestData('{{ route('cambiar-vuc') }}', '', true, '', 'POST', 1, '', true, false,  ['Tipo/1'])">
                            <i class="fas fa-toggle-off"></i></button>
                        @endif

                    </div>
                @endif

                <div hidden class="mx-4 d-flex justify-content-center align-items-center">

                    @if($user==9662 || $user == 9661 || $user == 55 || $user == 7019 || $user == 174 || $user == 7647 || $user == 7209)

                        <button  class="btn btn-secondary"
                            onclick="consumirVuc()"><i class="fas fa-cogs"></i>Obtener proyectos DTC
                        </button>

                    @endif
                </div>


                <input type="hidden" id="fecha-dato" hidden>


                <div class="ms-auto text-muted">
                    <div class="col-auto ms-auto d-print-none">
                        <div class="d-flex">
                            <div id="buscador">
                                <div class="me-3">
                                    <div class="input-icon">
                                        <input type="text" name="buscar" id="buscar" class="form-control item-busqueda"
                                            placeholder="Buscar..."
                                            onkeyup="Buscador('{{ route('proyectos.buscador') }}', '#TBodyProyectos', this, event.keyCode)">
                                        <span class="input-icon-addon">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap" id="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>INFORMACIÓN GENERAL</th>
                            <th>ESTADO GENERAL</th>
                            <th>ACTIVIDAD ACTUAL</th>
                            <th>FECHA ACTIVIDAD</th>
                            <th>CATEGORIZACIÓN</th>
                            <th>ORIGEN</th>
                            <th>ACCIONES</th>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td>
                                <select name="" id="estado" class="form-control item-busqueda">
                                    <option value="0" selected>Seleccionar</option>
                                    @foreach ($estados as $item)
                                        <option value="{{$item->ESTG_ID}}">{{$item->ESTG_NOMBRE}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="" id="actividad" class="form-control item-busqueda">
                                    <option value="0" selected>Seleccionar</option>
                                    @foreach ($actividades as $item)
                                        <option value="{{$item->ACTI_ID}}">{{$item->ACTI_NOMBRE}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="date" class="form-control item-busqueda" id="fecha">
                            </td>
                            <td>
                                <select name="" id="categoria" class="form-control item-busqueda">
                                    <option value="0" selected>Seleccionar</option>
                                    @foreach ($categorias as $item)
                                        <option value="{{$item->CATE_ID}}">{{$item->CATE_NOMBRE}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody id="TBodyProyectos" class="contentPager" link="#TBodyProyectos">
                        @include('main.proyectos.data')
                    </tbody>
                </table>
                <br>
            </div>
        </div>
    @endsection
