<x-modal-card>

    @slot('titulo')
      PRESTADOR DE SERVICIO
    @endslot

    @slot('body')
    <form class="row col-12 m-0 p-0 mt-1" novalidate id="FormPrestador" novalidate>
        @csrf
        <input type="hidden" name="Id" id="Id" required value="{{$Info->id}}">

        <div class="alert alert-info" role="alert">
            <div class="row">
                <div class="col-3">
                    <div class="row">
                        <div class="input-group mb-3">
                            <p class="mr-2" value="">{{$tituloCheck}}</p>
                            <div class="input-group-prepend ml-2">
                                <div class="input-group-text">
                                    @if($Info->ACTUALIZODATOS)
                                        <input type="checkbox"  name="checkActualizoDatos"  checked>
                                    @else
                                        <input type="checkbox"  name="checkActualizoDatos">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-9">
                    <label for="">{{$mensaje}}</label>
                </div>
            </div>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Nombre:</label>
            <input class="form-control" id="Nombre" name="Nombre" required value="{{$Info->NOMBRE}}" />
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Número de registro</label>
            <input class="form-control" id="NumeroRegistro" name="NumeroRegistro" required value="{{$Info->NUMERO_REGISTRO}}" />
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Grado academico:</label>
            <input class="form-control" id="GradoAcademico" name="GradoAcademico" value="{{$Info->GRADO_ACADEMICO}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Sexo:</label>
            <select name="Sexo" id="Sexo" class="form-control">
                <option value="Masculino" {{ $Info->Sexo == 'Masculino' ? 'selected' : '' }} >Masculino</option>
                <option value="Femenino" {{ $Info->Sexo == 'Femenino' ? 'selected' : '' }} >Femenino</option>
            </select>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Número documento:</label>
            <input class="form-control" id="NumeroDocumento" name="NumeroDocumento" value="{{$Info->NUMERO_DOCUMENTO}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Representante legal:</label>
            <input class="form-control" id="RLegal" name="RLegal"
             value="{{$Info->REPRESENTANTE_LEGAL}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Numero documentos:</label>
            <input class="form-control" id="NDocumentor" name="NDocumentor" value="{{$Info->NUMERO_DOCUMENTOR}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Giro actividad:</label>
            <input class="form-control" id="GActividad" name="GActividad"  value="{{$Info->GIRO_ACTIVIDAD}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Número actividad:</label>
            <input class="form-control" id="NActividad" name="NActividad"  value="{{$Info->NUMERO_ACTIVIDAD}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Direccioón domicilio:</label>
            <input class="form-control" id="DireccionD" name="DireccionD" value="{{$Info->DIRECCION_DOMICILIO}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Dirección notificación:</label>
            <input class="form-control" id="DireccionN" name="DireccionN"  value="{{$Info->DIRECCION_NOTIFICACION}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Teléfono:</label>
            <input class="form-control" name="Telefono" id="Telefono" required value="{{$Info->TELEFONO}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Fax:</label>
            <input class="form-control" name="Fax" id="Fax"  value="{{$Info->FAX}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Email:</label>
            <input class="form-control" name="Email" id="Email" required value="{{$Info->E_MAIL}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Nacionalidad:</label>
            <input class="form-control" name="Nacionalidad" id="Nacionalidad" required value="{{$Info->NACIONALIDAD}}"/>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-6 col-md-12 col-sm-12">
            <label>Tipo de prestador:</label>
            <select class="form-control" name="TPersona" id="TPersona">
                <option value="1" {{ $Info->TPERSONA == 1 ? 'selected' : ''}}>PROFESIONAL</option>
                <option value="2" {{ $Info->TPERSONA == 2 ? 'selected' : ''}}>EMPRESA</option>
            </select>
        </div>

        <div class="form-group mb-3 mt-1 col-xl-12">
            <label>Observaciones:</label>
            <textarea class="form-control" style="min-height: 100px;" name="Obsevacion"
            id="Observacion" >{{$Info->OBSERCACIONES}}</textarea>
        </div>

    </form>

    @endslot


    @slot('opciones')

        <button onclick="MakeRequestData('{{ route('prestadores.guardar') }}', '{{$request->Contenedor}}'
                    , true, '#modal-used', 'POST', {{ $Info->id == 0 ? 6 : 3 }}, '#FormPrestador', true, true)"
                class="btn btn-success mb-2" type="button">
            Guardar &nbsp; <i class="fas fa-save"></i>
        </button>

        <button class="btn btn-outline-dark mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancelar &nbsp; <i class="fas fa-times"></i>
        </button>
    @endslot

</x-modal-card>
