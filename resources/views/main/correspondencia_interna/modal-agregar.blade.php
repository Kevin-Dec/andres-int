
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Agregar nueva correspondencia interna</h3>
                <hr>
                <form id="formAgregarCorrespondencia" class="form-horizontal" method="POST" novalidate>
                    @csrf
                    <div>
                        <div class="row">
                            <input hidden type="text" class="form-control" name="identificador" id="identificador" value="{{$identificador}}" placeholder="" maxlength="255">
                            <input hidden type="text" class="form-control" name="tipo" id="tipo" value="{{$tipo}}" placeholder="" maxlength="255" >

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">De: </label>
                                        <!--select class="selectBusqueda form-control"  style="width: 100%" name="de" id="de" required >
                                            @foreach ($empleados as $empleado)
                                              <option value="{{ $empleado['id'] }}">{{ $empleado['nombre'] }}</option>
                                            @endforeach
                                        </select-->

                                        <select class="selectBusqueda form-control"  style="width: 100%" name="de" id="de" required >
                                              <option value="588">CARLOS ANDRES SCHONENBERG LLACH</option>
                                              <option value="94">LUISA MARIA CAÑAS VILLACORTA</option>
                                              <option value="357">JOSE ALEJANDRO MACHUCA LAINEZ</option>
                                              <option value="114">SEBASTIAN CAMPOS MACHADO</option>
                                              <option value="507">KARLA EDITH POSADA QUINTEROS</option>
                                              <option value="463">JOSE ALFREDO PAULINO RAMOS</option>
                                              <option value="154">KAREN EMILIA CRUZ</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Institución: </label>
                                        <select class=" selectBusqueda form-control" style="width: 100%" name="institucion" id="institucion" required>
                                                @foreach ($instituciones as $institucion)
                                                    <option value="{{ $institucion['id_Institucion'] }}">{{ $institucion['nombreInstitucion'] }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <h4 style="color: red; padding-left:30px" class="heartBeat"><strong>¡Por favor no olvidar seleccionar su Gerencia!</strong></h4>
                                        <label class="form-label">Remitido por: </label>
                                        <!--select class=" selectBusqueda form-control" style="width: 100%" name="estructura" id="estructura" required>
                                                    <option value="131">DIRECCION GENERAL DE EVALUACION Y CUMPLIMIENTO AMBIENTAL</option>
                                                    <option value="132">GERENCIA DE EVALUACION AMBIENTAL</option>
                                                    <option value="133">GERENCIA DE CUMPLIMIENTO AMBIENTAL</option>
                                                    <option value="134">GERENCIA DE ORDENAMIENTO AMBIENTAL</option>
                                                    <option value="157">UNIDAD DE SISTEMA DE EVALUACION AMBIENTAL Y REGISTRO</option>
                                        </select-->

                                        <!--select class=" selectBusqueda form-control" style="width: 100%" name="estructura" id="estructura" required>
                                            <option value="190">DIRECCION GENERAL DE EVALUACION Y CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="191">GERENCIA DE EVALUACION AMBIENTAL</option>
                                            <option value="192">GERENCIA DE CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="193">GERENCIA DE ORDENAMIENTO AMBIENTAL</option>
                                            <option value="215">UNIDAD DE VALORACION AMBIENTAL INTEGRADA</option>
                                            <option value="216">UNIDAD DE SISTEMA DE EVALUACION AMBIENTAL Y REGISTRO</option>
                                            <option value="217">UNIDAD DE GESTION TECNICA</option>
                                        </select-->

                                        <!--select class="selectBusqueda form-control" style="width: 100%" name="estructura" id="estructura" required>
                                            <option value="249">DIRECCION GENERAL DE EVALUACION Y CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="250">GERENCIA DE EVALUACION AMBIENTAL</option>
                                            <option value="251">GERENCIA DE CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="252">GERENCIA DE ORDENAMIENTO AMBIENTAL</option>
                                            <option value="274">UNIDAD DE VALORACION AMBIENTAL INTEGRADA</option>
                                            <option value="275">UNIDAD DE SISTEMA DE EVALUACION AMBIENTAL Y REGISTRO</option>
                                            <option value="276">UNIDAD DE GESTION TECNICA</option>
                                        </select-->

                                        <select class="selectBusqueda form-control" style="width: 100%" name="estructura" id="estructura" required>
                                            <option value="310">DIRECCION GENERAL DE EVALUACION Y CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="311">GERENCIA DE EVALUACION AMBIENTAL</option>
                                            <option value="312">GERENCIA DE CUMPLIMIENTO AMBIENTAL</option>
                                            <option value="313">GERENCIA DE ORDENAMIENTO AMBIENTAL</option>
                                            <option value="332">UNIDAD DE VALORACION AMBIENTAL INTEGRADA</option>
                                            <option value="333">UNIDAD DE SISTEMA DE EVALUACION AMBIENTAL Y REGISTRO</option>
                                            <option value="334">UNIDAD DE GESTION TECNICA</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nro. Referencia: </label>
                                        <input type="text" class="form-control" name="referencia" id="referencia" value="{{ $referencia }}" placeholder="Número de referencia" maxlength="255">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">NFA: </label>
                                        <input type="text" class="form-control" name="nfa" id="nfa" value="{{ $nfa }}" placeholder="" maxlength="255" >
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">CIC: </label>
                                        <input type="text" class="form-control" name="cic" id="cic" value="" placeholder="" maxlength="255">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nro. Req Judicial: </label>
                                        <input type="text" class="form-control" name="reqjudicial" id="reqjudicial" value=" " placeholder="" maxlength="255">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Para: </label>
                                        <input type="text" class="form-control" name="para" id="para" value="{{ $representante }}" placeholder="" maxlength="255" required>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Cargo: </label>
                                        <input type="text" class="form-control" name="cargo" id="cargo" value="{{ $cargo }}" placeholder="" maxlength="255" required>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Asunto: </label>
                                        <input type="text" class="form-control" name="asunto" id="asunto" value="{{$asunto}}" placeholder="" style="width: 100%" required>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label">Contenido: </label>
                                        <textarea class="form-control" name="contenido" cols="80" rows="10" id="contenido" value="" placeholder="" required></textarea>
                                    </div>
                                </div>

                            </div>
                    </div>

                        <div class="d-flex flex-row-reverse">
                            <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancelar &nbsp; <i class="text-light fas fa-times"></i> </a>
                            <a id="guardarCorrespondencia" type="button" onclick="MakeRequestData('{{ route('correspondencia-interna') }}', '', true, '', 'POST', 1,'#formAgregarCorrespondencia', true)" class="btn btn-primary mx-4">
                                Guardar
                                &nbsp;
                                <i class="text-light fas fa-save"></i>
                            </a>
                        </div>

                </form>
            </div>
        </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.selectBusqueda').select2();
        });
    </script>





