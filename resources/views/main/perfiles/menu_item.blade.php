<h2 class="accordion-header" id="Menu-{{$item->MENU_ID}}">
    <div class="row">
        <div class="col-12 d-flex justify-content-between">
        
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ItemView-{{ $item->MENU_ID }}" aria-expanded="false"
                onclick="SetDataPermisos( '{{ route('perfiles.get_privilegios') }}', 'MenuItems-{{ $item->MENU_ID }}', 'IdMenu/{{ $item->MENU_ID }}')">
                {{$item->MENU_ETIQUETA}}
            </button>    
            
            <div class="d-flex justify-content-end">
                @if ($item->ROL_ID != null)
                    <button class="btn btn-outline-success" 
                    onclick="AppendDataRequest('{{route('perfiles.edit_permiso')}}','POST','','Menu-{{$item->MENU_ID}}', 2,'Id/{{$item->MENU_ID}}','Tipo/1','Rol/{{$rol_id}}')">
                        <i class="fas fa-toggle-on"></i>
                    </button>
                @else
                    <button class="btn btn-outline-red"
                    onclick="AppendDataRequest('{{route('perfiles.edit_permiso')}}','POST','','Menu-{{$item->MENU_ID}}', 2,'Id/{{$item->MENU_ID}}','Tipo/0','Rol/{{$rol_id}}')">
                        <i class="fas fa-toggle-off"></i>
                    </button>
                @endif
            </div>        
        </div>
    </div>
</h2>