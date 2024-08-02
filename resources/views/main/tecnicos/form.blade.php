<div class="row">
    <input type="hidden" value="{{ $request->Id }}" name="Id", id="Id" />
    <div class="mb-3 col-lg-6">
        <label class="form-label">Alias</label>
        <input type="text" class="form-control" name="TECN_ALIAS" id="TECN_ALIAS" value="{{ $Info->TECN_ALIAS }}"
            placeholder="Alias del técnico..." maxlength="30" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Coodinador</label>
        <select name="SUPE_ID" id="SUPE_ID" class="form-control" required>
            @foreach ($Coordinadores as $item)
                <option value="{{ $item->USUA_ID }}" {{ $item->USUA_ID == $Info->SUPE_ID ? 'selected' : '' }}>
                    {{ $item->TECN_ALIAS }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Grupo evaluador</label>
        <select class="form-control" id="GRUE_ID" name="GRUE_ID" required>
            @foreach ($Grupos as $item)
                <option value="{{ $item->GRUE_ID }}" {{ $item->GRUE_ID == $Info->GRUE_ID ? 'selected' : '' }}>
                    {{ $item->GRUE_NOMBRE }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Abogado autorizado</label>
        <select name="ABOA_ID" id="ABOA_ID" class="form-control" required>
            @foreach ($Abogados as $item)
                <option value="{{ $item->USUA_ID }}" {{ $item->USUA_ID == $Info->ABOA_ID ? 'selected' : '' }}>
                    {{ $item->TECN_ALIAS }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Es supervisor</label>
            <select class="form-select" name="TECN_SUPERVISOR" id="TECN_SUPERVISOR">
                <option value="1" {{ $Info->TECN_SUPERVISOR == 1 ? 'selected' : '' }}>Supervisor</option>
                <option value="0" {{ $Info->TECN_SUPERVISOR == 0 ? 'selected' : '' }}>Tecnico</option>
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Categoria del supervisor</label>
        <input type="text" class="form-control" name="TECN_SUPERVISORCATEGORIA" id="TECN_SUPERVISORCATEGORIA"
            value="{{ $Info->TECN_SUPERVISORCATEGORIA }}" placeholder="Categoria del supervisor..." maxlength="10">
    </div>

    <div class="mb-3 col-lg-6">
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="TECN_ACTIVO" id="TECN_ACTIVO" required>
                <option value="1" {{ $Info->TECN_ACTIVO == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $Info->TECN_ACTIVO == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>
    </div>

    <div class="mb-3 col-lg-6">
        <label class="form-label">Usuario</label>
        <input type="text" readonly class="form-control" id="nombre-user" value="{{ $Info->USUA_NOMBRE }}">
    </div>

    <input type="hidden" class="d-none" name="USUA_ID" id="USUA_ID" value="{{ $Info->USUA_ID }}"
        placeholder="usuario relacionado..." maxlength="10" required>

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
                onkeyup="if(event.keyCode == 13) MakeRequestData('{{ route('usuario.buscador', [1]) }}' + '/' + $(this).val(), '#bodyUsersTable', true)"
            @endslot


            @slot('header')
                <th>ID</th>
                <th>NOMBRE</th>
                <th>ACCIONES</th>
            @endslot

            @slot('body')
                @include('main.usuario.tecnico-usuario')
            @endslot

        </x-table>

    </div>


<div>
