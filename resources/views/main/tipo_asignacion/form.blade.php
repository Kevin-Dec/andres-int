<div class="row">
    <div class="mb-3 col-lg-6">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="TIPA_NOMBRE" id="TIPA_NOMBRE" value="{{old('TIPA_NOMBRE', $datos['info']->TIPA_NOMBRE ?? '')}}" placeholder="Nombre de tipo de asignación..." maxlength="100" required autofocus>
    </div>
    <div class="mb-3 col-lg-6">
        @php
            if(!empty($datos['info']->TIPA_ESTADO) && $datos['info']->TIPA_ESTADO == 1){
                $Ress = 1;
            }else{
                $Ress = 2;
            }    
        @endphp
        <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="TIPA_ESTADO" id="TIPA_ESTADO" required>
                <option value="1" {{old('TIPA_ESTADO', ($Ress == 1) ? 'selected':'')}}>Activo</option>
                <option value="0" {{old('TIPA_ESTADO', ($Ress == 2) ? 'selected':'')}}>Inactivo</option>
            </select>
        </div>
    </div>
<div>