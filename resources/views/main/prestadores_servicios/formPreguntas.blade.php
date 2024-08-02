<input type="text" class="form-control" name="IdProyecto" id="IdProyecto" value="{{ $request->IdProyecto }}" hidden>
<input type="text" class="form-control" name="IdPrestador" id="IdPrestador" value="{{ $request->IdPrestador }}" hidden>

<div class="row">
    <div class="col-sm-12 col-md-12">
        <div class="mb-3">
            @foreach ($Respuestas as $Respuesta)
                <label class="col-11 mx-2">{{$Respuesta->PREG_NOMBRE}}</label>
                <label class="col-11 mx-2">{{$Respuesta->OPCI_NOMBRE}}</label><br><br>
            @endforeach
            <div class="d-flex flex-row-reverse">
                @foreach ($calificacion as $item)
                    <label class="col-11 mx-2">Total calificación: {{$item->PRES_CALIFICACION}}</label>
                @endforeach
            </div>
            @foreach ($Preguntas as $pregunta)
                <input type="text" class="form-control" name="pregunta[{{ $pregunta->PREG_ID }}]" id="pregunta" value="{{ $pregunta->PREG_ID }}" hidden>
                <label name="pregunta" id="pregunta" class="col-11 mx-2">{{$pregunta->PREG_NOMBRE}}</label>
                <select class="form-select" name="respuesta[{{ $pregunta->PREG_ID }}]" id="respuesta">
                    @foreach ($Opciones as $opcion)
                        <option value="{{$opcion->PREO_ID}}">{{$opcion->OPCI_NOMBRE}}</option>
                    @endforeach
                </select><br>
            @endforeach
        </div>
    </div>
</div>