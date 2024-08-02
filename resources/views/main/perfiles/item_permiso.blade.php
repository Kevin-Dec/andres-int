<div class="col-xl-6 col-md-6 col-sm-12 p-2" id="Privilegio-{{$item->PRIV_ID}}">
    <div class="card col-12">
        <div class=" col-12 row p-2 d-flex">
            <div class=" col-9 justify-content-start align-content-center">{{$item->PRIV_NOMBRE}}</div>
            <div class="col-3 d-flex justify-content-end">
                @if ($item->ROL_ID != null)
                    <button class="btn btn-outline-success" 
                    onclick="AppendDataRequest('{{route('perfiles.edit_privilegio')}}','POST','','Privilegio-{{$item->PRIV_ID}}', 2,'Id/{{$item->PRIV_ID}}','Tipo/1')">
                        <i class="fas fa-toggle-on"></i>
                    </button>
                @else
                    <button class="btn btn-outline-red"
                    onclick="AppendDataRequest('{{route('perfiles.edit_privilegio')}}','POST','','Privilegio-{{$item->PRIV_ID}}', 2,'Id/{{$item->PRIV_ID}}','Tipo/0')">
                        <i class="fas fa-toggle-off"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>