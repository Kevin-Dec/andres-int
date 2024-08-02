<input type="text" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $datos['idEvaluacion'] }}" hidden>
<input type="text" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $datos['idDetalle'] }}" hidden>

<script type="text/javascript">
    $(document).ready(function() {
        $('.selectBusqueda').select2();
    });

</script>

<div class="row">
    <div class="col-sm-12 col-md-12">
        <div class="mb-3">
            <label class="form-label">Prestador a asignar</label>
            <select class="form-select selectBusqueda" name="id" id="id" style="width: 100%">
                @foreach ($datos['prestadores'] as $prestador)
                    <option value="{{$prestador->id}}">{{$prestador->NOMBRE}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
