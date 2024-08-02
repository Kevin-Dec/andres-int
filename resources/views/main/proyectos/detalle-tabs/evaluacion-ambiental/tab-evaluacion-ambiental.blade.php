<div class="row">
    <div class="col-12 d-flex justify-content-between">
            <h3>Otros documentos relacionados a la evaluación ambiental</h3>
            <button class="btn btn-primary mb-2" onclick="MakeRequestData('{{route('evaluacion-nuevo-doc')}}', '#modal-content', true, '#modal-used', 'POST',
            2, '', false, false, ['proyecto/{{$PROY_ID}}', 'evaluacion/{{$EVAL_ID}}', 'NoMail/1'])">
                Nuevo documento &nbsp; <i class="fas fa-plus"></i>
            </button>
    </div>
    <div class="col-12">
        <label class="d-none" id="lblEvalAmbiental">¿Estas seguro que quieres agregar un nuevo documento a la evaluacion ambiental?</label>

        <div id="listDocsEvaluacion">
            @foreach($documentos as $key => $item)
                @include('main.proyectos.detalle-tabs.auditoria.item-auditoria', ['EsEvaluacion' => true])
            @endforeach
        </div>
    </div>
</div>

<script>
    bootstrapValidate('#DOCU_NOTA', 'require: Es necesario que ingrese una nota.');
</script>
