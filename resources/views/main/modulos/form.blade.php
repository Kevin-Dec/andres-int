<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="MODU_NOMBRE" id="MODU_NOMBRE" value="{{old('MODU_NOMBRE', $datos['info']->MODU_NOMBRE ?? '')}}" placeholder="Nombre del modulo..." maxlength="30" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        <label class="form-label">Detalle</label>
        <input type="text" class="form-control" name="MODU_DETALLE" id="MODU_DETALLE" value="{{old('MODU_DETALLE', $datos['info']->MODU_DETALLE ?? '')}}" placeholder="Detalle del modulo..." maxlength="100">
    </div>
    <div class="mb-3 col-lg-6">

        @php
            if(!empty($datos['info']->MODU_TIPO) && $datos['info']->MODU_TIPO == 1){
                $Ress = 1;
            }else{
                $Ress = 2;
            }    
        @endphp
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="MODU_TIPO" id="MODU_TIPO" required>
                <option value="1" {{old('MODU_TIPO', ($Ress == 1) ? 'selected':'')}}>Modulo</option>
                <option value="0" {{old('MODU_TIPO', ($Ress == 2) ? 'selected':'')}}>Menu</option>
            </select>
        </div>
    </div>
    <div class="mb-3 col-lg-6">
        @php
            if(!empty($datos['info']->MODU_ESTADO) && $datos['info']->MODU_ESTADO == 1){
                $Ress = 1;
            }else{
                $Ress = 2;
            }    
        @endphp
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="MODU_ESTADO" id="MODU_ESTADO" required>
                <option value="1" {{old('MODU_ESTADO', ($Ress == 1) ? 'selected':'')}}>Activo</option>
                <option value="0" {{old('MODU_ESTADO', ($Ress == 2) ? 'selected':'')}}>Inactivo</option>
            </select>
        </div>
    </div>
<div>