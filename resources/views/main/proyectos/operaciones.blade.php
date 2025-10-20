
<x-modal-card>

    @slot('titulo')
        Registrar actividad
    @endslot

    @slot('body')


    <input type="text" class="form-control" name="EVAL_ID" id="EVAL_ID" value="{{ $datos['idEvaluacion'] }}" hidden>
    <input type="text" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $datos['idDetalle'] }}" hidden>

        <x-table>
            @slot('header')
                <th>Eliminar</th>
                <th>Fecha</th>
                <th>Actividad</th>
                <th>Notas</th>
                <th>Técnico</th>
            @endslot

            @slot('btnAdicionales')

            {{-- DESPUÉS (Correcto para Bootstrap 5) --}}
                <a class="btn" data-bs-toggle="collapse" data-bs-target="#nuevaactividad" role="button" aria-expanded="false" aria-controls="nuevaactividad">
                    Nueva Actividad
                </a>

                

            @endslot

            @slot('divAdd')

                <div class="collapse" id="nuevaactividad">
                    <div class="card card-body">
                        <form id="FormActividad"
                        class="form-horizontal" method="POST" novalidate>
                            @csrf
                            <div class="form-group row">
                                <div class="col-12 text-right">
                                    Actividades:
                                    <select name="Actividad" id="Actividad" onchange="filterSelectorToEachAnother('{{route('actividad-por-proyecto')}}', 'ACTI_ID')" class="form-select" required>
                                        @foreach($Grupos as $item)
                                            <option  value="{{$item->ACTI_ID}}">{{$item->ACTI_NOMBRE}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 text-right">
                                    Notas:
                                    <textarea class="form-control" name="Comentario" id="Comentario" cols="4" rows="3" required></textarea>
                                </div>
                            </div><br>
                            <div class="form-group row">
                                <div class="col-sm-6 text-left">
                                    <button href="#" class="btn btn-danger" type="reset">Cancel &nbsp; <i class="text-light fas fa-times"></i> </button>
                                    <a id="guardar" type="button" onclick="MakeRequestData('{{route($url)}}', '', true, '', 'POST', 1, '#FormActividad', true)" class="btn btn-success">
                                        Guardar
                                        &nbsp;
                                        <i class="text-light fas fa-save"></i>
                                    </a>
                                </div>
                                <div class="col-sm-6 text-left">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <label class="d-none" id="DocumentAlert">¿Está seguro que quiere eliminar esta actividad?</label> <!--Aqui agregado-->


            @endslot

            @slot('body')
                @foreach($historial as $key => $historia)
                    @if (Session::get('EvalActual')->EVAL_ID == $historia->EVAL_ID)
                    <tr id="HActividad-{{$historia->HISA_ID}}" style="background: white;" idEvaluacion="{{$historia->EVAL_ID}}" idHisa="{{$historia->HISA_ID}}">

                        <th>
                            @if (in_array(18, Session::get('privilegios')))
                                <button class="btn btn-danger"
                                    onclick="MakeRequestData('{{route('eliminar-historial')}}', '', true, '', 'POST',
                                    1, '', true, false, ['NeedAsk/#DocumentAlert', 'IdHistorial/{{$historia->HISA_ID}}', 'IdEval/{{$historia->EVAL_ID}}'])">
                                    <i class="fa fa-trash-alt"></i>
                                </button>
                            @endif
                        </th>
                        <th><h6>{{ \Carbon\Carbon::parse($historia->HISA_FECHAACTIVIDAD)->format('d/m/Y h:i a') }}</h6></th>
                        <th><h6>{{ $historia->ACTI_NOMBRE}}</h6></th>
                        <th><h6>{{ $historia->HISA_COMENTARIOS}}</h6></th>
                        <th><h6>{{ $historia->TECN_ALIAS}}</h6></th>
                    </tr>
                    @endif
                @endforeach
            @endslot


        </x-table>
    @endslot

    @slot('opciones')
        <button class="btn btn-danger"  data-bs-dismiss="modal">
            <i class="fas fa-times"></i> &nbsp; &nbsp; Cancelar
        </button>
    @endslot

</x-modal-card>
