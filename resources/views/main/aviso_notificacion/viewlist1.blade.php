
<div class="col-12 row m-auto">
    @php $Contador = 0; @endphp
    @foreach($Notificaciones as $Noty)
        @php $Contador++; @endphp

        <div class="card-body shadow m-2 bg-white col-xl-5 col-md-5 col-sm-12 p-0">

            <div class="p-2">
                <div class="text colorTextSea"><strong>Tipo de documento: </strong> <span id="Item{{$Contador}}-Tipo">{{$Noty->TIPO}}</span></div>
            </div>

            <hr class="mt-0 mb-1 col-12">

            <span class="d-none" id="Item{{$Contador}}-IdItem">{{$Noty->ID}}</span>
            <span class="d-none" id="Item{{$Contador}}-SubTipo">{{$Noty->SUB_TIPO}}</span>
            <span class="d-none" id="Item{{$Contador}}-IdSubTipo">{{$Noty->ID_SUB_TIPO}}</span>
            <span class="d-none" id="Item{{$Contador}}-IdEvaluacion">{{$Noty->EVAL_ID}}</span>
            <span class="d-none" id="Item{{$Contador}}-Adjunto">{{$Noty->ADJUNTO}}</span>
            <span class="d-none" id="Item{{$Contador}}-IdProyecto">{{$Noty->PROY_ID}}</span>
            <span class="d-none" id="Item{{$Contador}}-Usuario">{{$Noty->USUA_ID}}</span>
            <span class="d-none" hidden id="Item{{$Contador}}-Url">{{$Noty->ADJUNTO . '_' . $Noty->migrado}}</span>

            <div class="row p-3">


                <div class="col-xl-9 col-md-12 col-sm-12 row">

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Nombre del proyecto: </strong></div>
                        <div class="small" id="proceso">{{$Noty->PROY_NOMBRE}}</div>
                    </div>

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Fecha: </strong></div>
                        <div class="small">{{$Noty->FECHA}}</div>
                    </div>

                    <div class="col-xl-4 col-md-6 col-sm-12 mb-2">

                        <div class="small"><strong>Evaluando: </strong></div>
                        <div class="small">{{$Noty->CATEGORIA}}</div>
                    </div>

                </div>



                   
    




                <div class="col-xl-3 col-md-12 cols-sm-12 mt-3">
                            
                
                    {{-- INICIO CORRECCIÓN TRY-CATCH --}}
                        @php
                            $urlDescarga = '#';
                            try {
                                // Intentamos obtener la URL real (funcionará en Producción)
                                $urlDescarga = DocMigrado($Noty->ADJUNTO, $Noty->migrado);
                            } catch (\Throwable $e) {
                                // Si falla (en Desarrollo), ponemos un enlace vacío para que no rompa la página
                                $urlDescarga = 'javascript:void(0)'; 
                            }
                        @endphp

                        <a class="btn colorSea" href="{{ $urlDescarga }}" target="_blank">
                            <i class="fas fa-cloud-download-alt text-white"></i>
                        </a>
                    {{-- FIN CORRECCIÓN --}}



                    <button class="btn btn-white" onclick="MakeRequestData('{{route('aviso_noti.modal', [$Noty->PROY_ID, 2, $Noty->USUA_ID, $Contador])}}', '#modal-content', true, '#modal-used' )"><i class="fas fa-search"></i></button>
                    <button class="btn btn-success" onclick="MakeRequestData('{{route('aviso_noti.modal', [$Noty->PROY_ID, 1, $Noty->USUA_ID, $Contador])}}', '#modal-content', true, '#modal-used')"><i class="fas fa-thumbs-up"></i></i></button>
                </div>

                <hr class="mt-3 mb-1 col-12">

                <div class="col-12">
                    <div class="small"><strong>Notas: </strong></div>
                    <div class="small text-justify">{{$Noty->NOTAS}}</div>
                </div>

            </div>
        </div>

    @endforeach

</div>

<div class="d-flex justify-content-end">
    @if($Pagina > 1)
        <button onclick="MakeRequestData('{{ route('aviso_noti.buscar', [$Pagina - 1, $Busqueda]) }}', '#DivNotificaciones', true)" class="btn rounded">‹ Anterior</a>
    @endif

    @if(count($Notificaciones) == 10)
        <button  onclick="MakeRequestData('{{ route('aviso_noti.buscar', [$Pagina + 1, $Busqueda]) }}', '#DivNotificaciones', true)" class="btn rounded">Siguiente ›</a>
    @endif
</div>


