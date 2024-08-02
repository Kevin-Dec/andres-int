
@foreach ($Instituciones as $item)
<div class="card" id="{{$item->INST_ID}}">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div class="institucion">{{$item->INST_NOMBRE}} ( {{$item->INST_SIGLA}} )</div>
        </div>
    </div>
</div>
@endforeach
