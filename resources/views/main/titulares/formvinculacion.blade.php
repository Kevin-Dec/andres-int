<div class="row">

    <div class="mb-3 col-lg-12">
        <label class="form-label">Titular</label>
        <input type="text" class="form-control" name="nombre-titular" id="nombre-titular" value="{{ $Info->TITU_NOMBRE }}"
            placeholder="nombre del titular..." maxlength="30" required autofocus>
    </div>
    <div class="mb-3 col-lg-12">
        <label class="form-label">Usuario Creador</label>
        <input type="text" class="form-control" name="correo_user" id="correo_user" value="{{ $Info->USUA_LOGIN }}"
            placeholder="usuario creador.." maxlength="30" required autofocus>
    </div>

    <div class="mb-3 col-lg-12">
        <label class="form-label">Usuario</label>
        <input type="text" readonly class="form-control" id="nombre-user" value="{{ $Info->USUA_NOMBRE }}">
    </div>

    <div class="mb-3 col-lg-12">
        <label class="form-label">Proyectos - <span class="badge">{{$list_count}}</span></label>
        @if ($list_count>0)
            @foreach ($proy_list as $list)
                <input type="text" readonly class="form-control" id="proyecto_list" value="{{ $list->PROY_INICIALIDENTIFICADOR }}{{ $list->PROY_IDENTIFICADOR }}-{{ $list->PROY_ANIOIDENTIFICADOR }}->{{ $list->PROY_NOMBRE}}">
            @endforeach
        @else
            <input type="text" readonly class="form-control" id="proyecto_list" value="Sin Proyectos Vinculados">
        @endif

    </div>
    <input hidden class="form-control" name="USUA_ID" id="USUA_ID" value="{{ $Info->USUA_ID }}"
        placeholder="usuario creacion..." maxlength="10" required>

    <input hidden class="form-control" name="ID_TITULAR" id="ID_TITULAR" value="{{ $Info->TITU_ID }}"
        placeholder="id titular..." maxlength="10" required>

    <button class="btn colorSea text-white"
    type="button"
    onclick="$('#div-usuarios').toggleClass('d-none')">
        Asignar un usuario
    </button>

    <div class="d-none" id="div-usuarios">

        <x-table >
            @slot('idTabla', 'bodyUsersTable')

            @slot('titulo')
                usuarios
            @endslot

            @slot('accionBuscar')
                onkeyup="if(event.keyCode == 13) MakeRequestData('{{ route('usuario.buscador', [2]) }}' + '/' + $(this).val(), '#bodyUsersTable', true)"
            @endslot


            @slot('header')
                <th>ID</th>
                <th>NOMBRE</th>
                <th>CORREO</th>
                <th>ACCIONES</th>
            @endslot

            @slot('body')
                @include('main.usuario.titular-usuario')
            @endslot

        </x-table>

    </div>


<div>
