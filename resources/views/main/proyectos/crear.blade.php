 @php
    $accion = ($datos['accion'] == 'actualizar') ? 'proyectos.actualizar':'proyectos.guardar';
 @endphp
<form action="@if ($datos['accion'] == 'actualizar')
    {{route($accion, $datos['info']->PROY_ID)}}
@else
    {{route($accion)}}
@endif" id="form-general" tipo_action="{{$datos['accion']}}" class="form-horizontal" method="POST">
    @csrf @if ($datos['accion'] == 'actualizar')
        @method('put')
    @endif
    <div>
        @include('main.proyectos.form')
    </div>
    <div class="text-right">
        <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel</a>
        <button type="submit" class="btn btn-primary">@if ($datos['accion'] == 'actualizar')
            {{__('Editar')}}
        @else
            {{__('Guardar')}}
        @endif</button>
    </div>
</form>
