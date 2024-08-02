<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="OFIC_NOMBRE" id="OFIC_NOMBRE" value="{{old('OFIC_NOMBRE', $datos['info']->OFIC_NOMBRE ?? '')}}" placeholder="Nombre de la oficina..." maxlength="30" required autofocus>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Municipio</label>
            <select class="form-select" name="MUNI_ID" id="MUNI_ID" required>
                @foreach ($municipios as $municipio)
                    <option value="{{$municipio->MUNI_ID}}" {{old('MUNI_ID', !empty($datos['info']->MUNI_ID) && $datos['info']->MUNI_ID == $municipio->MUNI_ID ? 'selected':'')}}>{{$municipio->MUNI_NOMBRE}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
            @php
                if(!empty($datos['info']->OFIC_ESTADO) && $datos['info']->OFIC_ESTADO == 1){
                    $Ress = 1;
                }else{
                    $Ress = 2;
                }    
            @endphp
            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="OFIC_ESTADO" id="OFIC_ESTADO" required>
                    <option value="1" {{old('OFIC_ESTADO', ($Ress == 1) ? 'selected':'')}}>Activo</option>
                    <option value="0" {{old('OFIC_ESTADO', ($Ress == 2) ? 'selected':'')}}>Inactivo</option>
                </select>
            </div>
    </div>
<div>
