<x-modal-card>

    @slot('titulo')
       Editar documento
    @endslot

    @slot('body')
        <div class="card">
            <label id="lblAddDocumentoQr" class="d-none">¿Estas seguro que quieres agregar un nuevo documento?</label>
            <div class="card-body">
                <form id="FormAgregarDocumentosVariosEditar" class="form-horizontal" method="POST" novalidate>
                    @csrf
                    <div>
                        <input class="form-control d-none" id="DOCVAR_ID" name="DOCVAR_ID"  value="{{ $documento->DOCVAR_ID }}">

                        <div class="row">

                            <div class="alert alert-success" role="alert">
                                <div class="row" >
                                    <div class="col-3">
                                        <div class="row">
                                            <div class="input-group mb-3">
                                                <p class="mr-2">Cerrar elaboración </p>
                                                <div class="input-group-prepend ml-2">
                                                    <div class="input-group-text">
                                                            <input type="checkbox" name="checkAprobado">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <label for="">Al cerrar la elaboración no podrá editar el documento</label>
                                    </div>
                                </div>
                            </div>

                            <div  class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Nombre del documento </label>
                                    <input class="form-control" id="DOCVAR_NOMBREDOC" name="DOCVAR_NOMBREDOC"  value="{{ $documento->DOCVAR_NOMBREDOC }}" required>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label"> Tipo de documento </label>
                                    <select class="form-select" name="TIPD_ID" id="TIPD_ID" >
                                        <option selected value="{{ $documento->TIPD_ID }}" required >{{ $documento->TIPD_NOMBRE }}</option>
                                        @foreach ($tiposDocumentos as $item)
                                                <option value="{{$item->TIPD_ID}}">{{$item->TIPD_NOMBRE}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label"> Documento adjunto </label>
                                    <input type="file" class="form-control" name="DOCVAR_ADJUNTO" id="DOCVAR_ADJUNTO" value="{{ $documento->DOCVAR_ADJUNTO }}" >
                                </div>
                            </div>

                            <div  class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Notas </label>
                                    <textarea class="form-control" id="DOCVAR_NOTA" name="DOCVAR_NOTA" rows="3" >{{ $documento->DOCVAR_NOTA }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    @slot('opciones')
                        <div class="d-flex flex-row-reverse">
                            <a href="#" class="btn btn-danger" data-bs-dismiss="modal">Cancel &nbsp; <i class="text-light fas fa-times"></i> </a>
                            <a id="guardarDocumento" type="button" onclick="MakeRequestData('{{ route('documentoqr.editar') }}', '', true, '', 'POST', 1,'#FormAgregarDocumentosVariosEditar', true)" class="btn btn-primary mx-4">
                                Editar
                                &nbsp;
                                <i class="text-light fas fa-save"></i>
                            </a>
                        </div>
                    @endslot
                </form>
            </div>
        </div>

    @endslot

    </x-modal-card>
