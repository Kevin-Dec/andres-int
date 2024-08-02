<x-modal-card>

    @slot('titulo')
        {{ $Titulo }}
    @endslot

    @slot('body')

        <form id="FormAAccion" class="p-0 m-0">
            @csrf
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Identificador:</strong></div>
                <div class="small text-black col-xl-7 col-md-12 col-sm-12">
                    {{ $Proyecto->PROY_IDENTIFICADOR }}-{{ $Proyecto->PROY_ANIOIDENTIFICADOR }}</div>
            </div>
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Nombre proyecto:</strong></div>
                <div class="small text-black col-xl-7 col-md-12 col-sm-12">{{ $Proyecto->PROY_NOMBRE }}</div>
            </div>
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Titular:</strong></div>
                <div class="small text-black col-xl-7 col-md-12 col-sm-12">{{ $Proyecto->TITU_NOMBRE }}</div>
            </div>
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Categoria:</strong></div>
                <div class="small text-black col-xl-7 col-md-12 col-sm-12">{{ $Proyecto->CATE_ID }}</div>
            </div>
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Fecha ingreso:</strong></div>
                <div class="small text-black col-xl-7 col-md-12 col-sm-12">{{ $Proyecto->PROY_FCREACION }}</div>
            </div>
            <div class="input-group row m-0 mb-2">
                <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Justificación de la acción:</strong>
                </div>
                <textarea class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="Comentario" name="Comentario"
                    required></textarea>
            </div>

            @if (isset($PanelModifica))
                <div class="col-12 row p-0 m-0">
                    <div class="input-group row m-0 mb-2">
                        <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Agregue la modificación a
                                realizar:</strong></div>
                        <div class="card-body shadow mt-2">

                            <div class="d-flex justify-content-end">
                                <button class="btn btn-success justify-content-end" type="button"
                                    onclick="$('#DivSolicitud').removeClass('d-none')"><i
                                        class="fas fa-plus"></i>&nbsp;&nbsp;&nbsp;Agregar</button>
                            </div>

                            <div class="text-black col-12 row mt-2 mb-3 d-none" id="DivSolicitud">
                                @csrf
                                <label class="col-12"><strong>Modificación solicitada:</strong></label>
                                <select class="form-control col-12" name="ModiItem" id="ModiItem" required>
                                    @foreach ($TiposModi as $TipoModi)
                                        <option value="{{ $TipoModi->TIPM_ID }}">{{ $TipoModi->TIPM_TIPO }}</option>
                                    @endforeach
                                </select>

                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary"
                                            onclick="AppendDataRequest('{{ route('modificacion-evaluacion-item') }}','post','','#tableModificaciones',0,'ModiItem/getValue')"><i
                                            class="fas fa-save"></i>&nbsp;&nbsp;&nbsp;Guardar
                                    </button>
                                    <button type="button" class="btn btn-danger"
                                            onclick="$('#DivSolicitud').addClass('d-none')"><i
                                            class="fas fa-window-close"></i>&nbsp;&nbsp;&nbsp;Cancelar
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table card-table table-vcenter text-nowrap" id="data-table">
                                    <thead>
                                        <tr>
                                            <th>MODIFICACIÓN SOLICITADA</th>
                                            <th>ELIMINAR</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableModificaciones">
                                        @foreach ($Modificaciones as $Modificacion)
                                            @include('main.proyectos.rowmodificacion')
                                        @endforeach
                                    </tbody>
                                </table>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (isset($divauditoria))
                <div class="col-12 row p-0 m-0">
                    <div class="input-group row m-0 mb-2">
                        <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Tipo de selección:</strong></div>
                        <select class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="SelectBox"
                            name="SelectBox" required>
                            <option value="" selected disabled>Favor seleccionar opción</option>
                            <option value="1">Nueva auditoria o inspección</option>
                            <option value="2">Reprogramar auditoria o inspecciónphp</option>
                        </select>
                    </div>

                    <div class="input-group row m-0 mb-2">
                        <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Fecha de programación de
                                auditoria:</strong></div>
                        <input type="date" class="form-control small text-black col-xl-7 col-md-12 col-sm-12"
                            id="FechaAuditoria" name="FechaAuditoria" required />
                    </div>

                    <div class="input-group row m-0 mb-2">
                        <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Tipo de auditoria:</strong></div>
                        <select class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="TipoAuditoria"
                            name="TipoAuditoria" required>
                            @foreach ($Auditorias as $Auditoria)
                                <option value="{{ $Auditoria->TIPA_ID }}">{{ $Auditoria->TIPA_NOMBRE }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group row m-0 mb-2">
                        <div class="small text-black col-xl-5 col-md-12 col-sm-12"><strong>Tipo de requerimiento de
                                auditoria:</strong></div>
                        <select class="form-control small text-black col-xl-7 col-md-12 col-sm-12" id="RequireTipo"
                            name="RequireTipo" required>
                            @foreach ($Requerimientos as $Requerimiento)
                                <option value="{{ $Requerimiento->TIPR_ID }}">{{ $Requerimiento->TIPR_NOMBRE }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            @endif

            <input type="hidden" value="{{ $Proyecto->PROY_ID }}" name="IdProyecto" />
            <input type="hidden" value="{{ $Actividad }}" name="Actividad" id="Actividad" name="Actividad" />
            <input type="hidden" value="{{ $Actividad }}" name="Accion" id="Accion" name="Accion" />
        </form>
    @endslot

    @slot('opciones')
        <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn {{ $btnColor }} text-white m-1"
            onclick="
            MakeRequestData('{{ route('guardar-proyecto-accion')}}', '', true,
             '', 'POST',4, '#FormAAccion', true)">{{ $btnText }}</button>

        @if ($showAccept)
            <button type="button" class="col-xl-3 col-md-5 col-sm-12 btn btn-green text-white m-1"
                onclick="$('#Actividad').val('1');MakeRequestData('{{ route('guardar-proyecto-accion') }}', '', true, '', 'POST',4, '#FormAAccion',true)">
                Aceptar proyecto</button>
        @endif
        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
