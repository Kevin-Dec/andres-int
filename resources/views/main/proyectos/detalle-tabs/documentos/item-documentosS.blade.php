<div class="col-12 m-0 p-0" id="tabdoc{{$item->DOCU_ID}}">
    <div class="card shadow mb-3" >
        <div class="card-body">
            <div class="row">
                <p style="display: none" id="documentoCargadoqr">{{ $item->DOCU_ID }}</p>
                <div class="col-12">
                    <div class="row">

                           @if ($item->FIRMA_ELECTRONICA == 1)
                                <div class="alert alert-info" role="alert">
                                    <strong>Documento firmado digitalmente (FEC)</strong>
                                    {{-- Icono de firma (tamaño aumentado a 30px para igualar la imagen anterior) --}}
                                    <i class="fas fa-file-signature" style="font-size: 30px; margin-left: 10px;"></i>
                                </div>
                            @endif

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y h:i a') }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->created_at}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Fecha</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->CATE_ID}} </h4>
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->CATE_NOMBRE }} </h4> --}}
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Proceso evaluado</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->TIPD_NOMBRE}} </h4>

                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Tipo de documento</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->DOCU_NOTA }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->DOCU_NOTA}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Notas</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->NOMBRE}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Prestador</p>
                                </div>
                            </div>
                        </div>

                        @if ($item->TIPD_ID == 32 || $item->TIPD_ID == 50 || $item->TIPD_ID == 35 || $item->TIPD_ID == 37 || $item->TIPD_ID == 46 || $item->TIPD_ID == 52 || $item->TIPD_ID == 81 || $item->TIPD_ID == 82 || $item->TIPD_ID == 83 || $item->TIPD_ID == 84 || $item->TIPD_ID == 85 || $item->TIPD_ID == 87 || $item->TIPD_ID == 90 )

                            <div class="col-sm-12 col-md-6">

                                @if (isset($item->COD_CORRESPONDENCIA) || $item->created_at < '2024-01-18' || $item->TIPD_ID == 83 || $item->TIPD_ID == 84 || $item->TIPD_ID == 85 || $item->TIPD_ID == 50)
                                  Correspondencia:
                                   <p id="correspondencia{{$item->DOCU_ID}}" style="display:inline-block" class="font-weight-bold my-0 py-0">{{$item->COD_CORRESPONDENCIA}}</p> <button style="display:inline-block" class="btn" onclick="copiarAlPortapapeles({{$item->DOCU_ID}})"><i class="fa fa-clone" aria-hidden="true"></i></button>

                                @else
                                   <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('correspondecia_interna_view', [$item->DOCU_ID, 2])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>Generar correspondencia</button>
                                @endif

                                &nbsp;&nbsp;&nbsp;&nbsp;

                                @if (!empty($item->COD_CORRESPONDENCIA) || !is_null($item->COD_CORRESPONDENCIA) || $item->created_at < '2024-01-18' || $item->TIPD_ID == 83 || $item->TIPD_ID == 84 || $item->TIPD_ID == 85 || $item->TIPD_ID == 50)

                                        <div class="my-1">
                                            <div class="row my-0 py-0 ">
                                                <div style="border: solid 1px black; border-radius:10px; margin-bottom: 10px">
                                                    <p><strong>Identificador QR </strong></p> <p id="documento{{$item->DOCU_ID}}">documento-{{$item->DOCU_ID}}</p>
                                                </div>

                                                <div class="contenedorqr "  id="contenedorqr{{$item->DOCU_ID }}">
                                                </div>

                                            </div>
                                            <div class="row my-0 py-0">
                                                <br>
                                                <button type="button" id="descargarQR{{$item->DOCU_ID}}"  onclick="descargarCodigoQR({{$item->DOCU_ID}})"  class="btn colorSea text-white">Descargar QR</button>
                                            </div>
                                        </div>

                                @else

                                        <h4 class="heartBeat">El código QR correspondiente al documento será generado al agregar la correspondencia</h4>

                                @endif

                            </div>

                        @else

                        @endif

                        <div class="col-sm-12 col-md-6">
                            <div class="my-1">
                                <div class="row my-0 py-0 ">
                                    {{-- <h4 class="font-weight-bold my-0 py-0"> {{ $item->TIPD_NOMBRE }} </h4> --}}
                                    <h4 class="font-weight-bold my-0 py-0"> {{$item->DOCU_PLAZO}} </h4>
                                </div>
                                <div class="row my-0 py-0">
                                    <p class="text-muted my-0 py-0">Plazo(días)</p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="row col-12">
                    <div class="col-auto p-2 bd-highlight">
                        <a target="_blank" href="{{ VerDocumento($item->DOCU_ADJUNTO, $item->DOCU_MIGRADO, $item->EVAL_ID, $item->tipo) }}" class="btn btn-outline-secondary"> <i class="text-secundary fas fa-download"></i> &nbsp; Descargar </a>
                    </div>


                    {{-- BOTÓN ACUSES DE RECIBO / HISTORIAL --}}
                        <div class="col-auto p-2 bd-highlight">
                            <button class="btn btn-info text-white" type="button"
                                onclick="MakeRequestData('{{ route('documentos.historial-visualizacion', [$item->DOCU_ID]) }}', '#modal-content', true, '#modal-used')">
                                <i class="fas fa-eye"></i> &nbsp; Acuses de Recibo
                            </button>
                        </div>


                        @if (in_array(24, Session::get('privilegios')))
                        <div class="col-auto p-2 bd-highlight">
                            <button class="btn btn-warning mb-2" type="button"
                                onclick="
                                MakeRequestData('{{route('tabDocs-modal')}}', '#modal-content', true, '#modal-used', 'POST',
                                            2, '', false, false, ['Tipo/1', 'Id/{{$item->DOCU_ID}}', 'Total/1', 'Contenedor/#tabdoc{{$item->DOCU_ID}}'])">
                                <i class="fas fa-edit"></i> &nbsp; Editar
                            </button>
                        </div>
                        @endif

                    <div class="col-auto p-2 bd-highlight">
                        @if(in_array(39, Session::get('privilegios')))
                           <button class="btn btn-danger"
                            onclick="MakeRequestData('{{route('proyectos.detalle-delete-documento')}}', '#tabdoc{{$item->DOCU_ID}}', true,
                                    '', 'POST', 3, '', true, false, ['NeedAsk/#DocumentAlert','IdDocumento/{{$item->DOCU_ID}}'])">
                                <i class="fa fa-trash-alt"></i>&nbsp; Eliminar
                           </button>
                        @endif
                    </div>

                    <div class="col-auto p-2 bd-highlight">
                        @if(in_array(45,Session::get('privilegios')))
                                <button class="btn btn-primary ms-2"
                                    onclick="MakeRequestData('{{ route('proyecto-documento.configurar', [$item->DOCU_ID]) }}', '#bigmodal-content', true, '#bigmodal-used')">
                                    <i class="fas fa-cogs"></i> &nbsp; Configuracion
                                </button>
                        @endif
                    <div>

                </div>

            </div>


        </div>
    </div>
</div>
</div>


<script>


function copiarAlPortapapeles(correspondencia) {
           var identificador = "correspondencia" + correspondencia;

            var contenido = document.getElementById(identificador);
            var seleccion = window.getSelection();
            var rango = document.createRange();
            rango.selectNodeContents(contenido);
            seleccion.removeAllRanges();
            seleccion.addRange(rango);

            document.execCommand("copy");

            seleccion.removeAllRanges();

            alert("¡Copiado al portapapeles!");
}

</script>



