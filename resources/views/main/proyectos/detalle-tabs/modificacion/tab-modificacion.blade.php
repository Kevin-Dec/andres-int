<div class="row">
    <div class="col-12 mb-3">
        <h3>Modificación de resolución</h3>
        <hr class="bg-warning shadow border-3 border-top border-secundary my-0">
    </div>

    <div class="card shadow mb-3">
        <div class="card-body">
            <div class="row d-flex justify-content-between">
                <div class="col-sm-12 col-md-9">
                    <div class="row">
                        <div class="row d-flex justify-content-center my-0 py-0 ">
                            <h3 id="lblNombreProyectoTabMod" class="text-center font-weight-bold my-0 py-0"> {{ $proyecto->PROY_NOMBRE }} </h3>
                        </div>
                        <div class="row d-flex justify-content-center my-0 py-0">
                            <p class="text-muted text-center my-0 py-0">Nombre proyecto</p>
                        </div>
                    </div>
                </div>
                
                @if(in_array(13, Session::get('privilegios')))
                    <div class="col-sm-12 col-md-3">
                        <div class="row d-flex justify-content-center ">
                            <button class="btn btn-warning mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEditProyecto" aria-expanded="false" aria-controls="collapseEditProyecto">
                                Editar &nbsp; <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            @if(in_array(13, Session::get('privilegios')))
                <div class="col-12">        
                    <div class="pb-4 ">
                        <div class="collapse" id="collapseEditProyecto">
                            <div class="card card-body bg-light">
                                
                                <div class="col-sm-12 mb-3">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 class="font-weight-bold my-0 py-0"> {{ $proyecto->PROY_NOMBRE }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Nombre actual</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 ">                                
                                    <form id="form_nombreProyecto" action="{{ route('cambiar-nombre-proyecto') }}" method="post" >                            
                                        <div class="row">
                                            @csrf
                                            <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $proyecto->PROY_ID }}">         
                                            <input type="hidden" class="form-control" name="contenido" id="contenido" value="CambioNombreProyecto">         
                                            <div class="col-sm-12 col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label"> Nuevo nombre del proyecto </label>
                                                    <input type="text" class="form-control" name="PROY_NOMBRE" id="PROY_NOMBRE" required>
                                                    @error('PROY_NOMBRE')
                                                    <br><small>El técnico a asignar es requerido</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label"> Notas </label>
                                                    <textarea class="form-control" name="PROY_NOTA" id="PROY_NOTA" cols="4" rows="3" required></textarea>
                                                    @error('PROY_NOTA')
                                                    <br><small>El técnico a asignar es requerido</small>
                                                    @enderror
                                                </div>
                                            </div>                                        

                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <button onclick="openModal( '{{ route('cambiar-nombre-proyecto') }}','POST', 'form_nombreProyecto', 'lblNombreProyectoTabMod/label','lblNombreProyectoTitulo/label' , 'tableSeguimientoProyecto/label')"
                                                            class="btn btn-success mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEditProyecto" aria-expanded="false" aria-controls="collapseEditProyecto">
                                                        Guardar &nbsp; <i class="fas fa-save"></i>
                                                    </button>
                                                </div>
                                                <div class="col-auto">

                                                    <button class="btn btn-outline-dark mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEditProyecto" aria-expanded="false" aria-controls="collapseEditProyecto">
                                                        Cancelar &nbsp; <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </form>                        

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>


<div class="card shadow mb-3">
        <div class="card-body">
            <div class="row d-flex justify-content-between">
                <div class="col-sm-12 col-md-9">
                    <div class="row">
                        <div class="row d-flex justify-content-center my-0 py-0 ">
                            <h3 class="text-center font-weight-bold my-0 py-0"> {{ $titularActual->TITU_NOMBRE }}</h3>
                        </div>
                        <div class="row d-flex justify-content-center my-0 py-0">
                            <p class="text-muted text-center my-0 py-0">Entidad relacionada</p>
                        </div>
                    </div>
                </div>
                
                @if(in_array(14, Session::get('privilegios')))
                    <div class="col-sm-12 col-md-3">
                        <div class="row d-flex justify-content-center ">
                            <button class="btn btn-warning mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEntidadRelacionada" aria-expanded="false" aria-controls="collapseEntidadRelacionada">
                                Editar &nbsp; <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            @if(in_array(14, Session::get('privilegios')))
                <div class="col-12">        
                    <div class="pb-4 ">
                        <div class="collapse" id="collapseEntidadRelacionada">
                            <div class="card card-body bg-light">
                                
                                <div class="col-sm-12 mb-3">
                                    <div class="my-1">
                                        <div class="row my-0 py-0 ">
                                            <h4 class="font-weight-bold my-0 py-0"> {{ $titularActual->TITU_NOMBRE }} </h4>
                                        </div>
                                        <div class="row my-0 py-0">
                                            <p class="text-muted my-0 py-0">Nombre actual</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 ">                                
                                    <form id="form_entidadProyecto" action="{{ route('cambiar-nombre-proyecto') }}" method="post" >                            
                                        <div class="row">
                                            @csrf
                                            <input type="hidden" class="form-control" name="PROY_ID" id="PROY_ID" value="{{ $proyecto->PROY_ID }}">   
                                            <input type="hidden" class="form-control" name="contenido" id="contenido" value="CambioEntidadProyecto">               
                                            <div class="col-sm-12 col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label"> Nuevo entidad del proyecto </label>                                            
                                                    <select name="TITU_ID" id="TITU_ID" class="form-select" required>
                                                        @foreach($titulares as $key => $item)
                                                            <option value="{{ $item->TITU_ID }}" {{ old('TITU_ID', !empty($item->TITU_ID) && $item->TITU_ID == $titularActual->TITU_ID ? 'selected':'')}}>{{ $item->TITU_NOMBRE }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('TITU_ID')
                                                    <br><small>El técnico a asignar es requerido</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label"> Notas </label>
                                                    <textarea class="form-control" name="PROY_NOTA" id="PROY_NOTA" cols="4" rows="3" required></textarea>
                                                    @error('PROY_NOTA')
                                                    <br><small>El técnico a asignar es requerido</small>
                                                    @enderror
                                                </div>
                                            </div>                                        

                                            <div class="row mt-2">
                                                <div class="col-auto">
                                                    <button onclick="openModal( '{{ route('cambiar-nombre-proyecto') }}','POST', 'form_entidadProyecto', 'lblNombreProyectoTabMod/label','lblNombreProyectoTitulo/label')"
                                                            class="btn btn-success mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEntidadRelacionada" aria-expanded="false" aria-controls="collapseEntidadRelacionada">
                                                        Guardar &nbsp; <i class="fas fa-save"></i>
                                                    </button>
                                                </div>
                                                <div class="col-auto">

                                                    <button class="btn btn-outline-dark mb-2" type="button" data-bs-toggle="collapse" data-target="#collapseEntidadRelacionada" aria-expanded="false" aria-controls="collapseEntidadRelacionada">
                                                        Cancelar &nbsp; <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </form>                        

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    
</div>


<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row d-flex justify-content-between">
            <div class="col-sm-12 col-md-9">
                <div class="row">
                    <div class="row d-flex justify-content-center my-0 py-0 ">
                        <h3 id="lblNombreProyectoTabMod" class="text-center font-weight-bold my-0 py-0"> {{  $Prestador->NOMBRE }} </h3>
                    </div>
                    <div class="row d-flex justify-content-center my-0 py-0">
                        <p class="text-muted text-center my-0 py-0">Prestador de servicio</p>
                    </div>
                </div>
            </div>
            
            @if(in_array(25, Session::get('privilegios')))
                <div class="col-sm-12 col-md-3">
                    <div class="row d-flex justify-content-center ">
                        <button class="btn btn-warning mb-2" type="button" data-bs-toggle="collapse" data-target="#collapsePrestadorProyecto" aria-expanded="false" aria-controls="collapsePrestadorProyecto">
                            Editar &nbsp; <i class="fas fa-edit"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        @if(in_array(25, Session::get('privilegios')))
            <div class="col-12">        
                <div class="pb-4 ">
                    <div class="collapse" id="collapsePrestadorProyecto">
                        <div class="card card-body bg-light">
                            
                            <div class="col-sm-12 mb-3">
                                <div class="my-1">
                                    <div class="row my-0 py-0 ">
                                        <h4 class="font-weight-bold my-0 py-0 nombrePrestador"> {{ $Prestador->NOMBRE }} </h4>
                                    </div>
                                    <div class="row my-0 py-0">
                                        <p class="text-muted my-0 py-0">Nombre actual</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 ">                            
                                <div class="row">     
                                    <div class="col-sm-12 col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label nombrePrestador"> Nuevo prestador de servicio </label>
                                            <div class="col-12 d-flex">
                                                <input type="text" class="form-control justify-content-start" name="Prestador" id="Prestador" required>
                                                <button class="btn btn-outline-success justify-content-end" type="button"
                                                onclick="AppendDataRequest( '{{ route('buscar-proyecto-prestador') }}','POST', '', '#bodyProyectoPrestador', 1, 'Filtro/' + $('#Prestador').val())"
                                                > <i class="fa fa-search"></i> </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="divPrestadores" class=" bg-white">
                                        <div class="table-responsive">
                                            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>NOMBRE</th>
                                                        <th>GRADO ACADEMICO</th>
                                                        <th>ASIGNAR</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="bodyProyectoPrestador">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-auto">

                                            <button class="btn btn-outline-dark mb-2" type="button" data-bs-toggle="collapse" data-target="#collapsePrestadorProyecto" aria-expanded="false" aria-controls="collapsePrestadorProyecto">
                                                Cancelar &nbsp; <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>