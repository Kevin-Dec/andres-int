
 @if(count($lstPreguntas) == 0)
    <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
 @else
  <div class="table-responsive">
     <table class="table table-vcenter card-table table-striped">
         {{-- table table-bordered table-hover" id="tb" --}}
         <thead>
             <tr>
                 <th>N°</th>
                 <th>PREGUNTA</th>
                 <th>TIPO ENTRADA</th>
                 <th>LONGITUD</th>
                 {{-- <th>ID DEPENDE</th> --}}
                 <th>CATEGORIZA</th>
                 <th>ORDEN</th>
                 <th>AYUDA</th>
                 <th>ACTIVA</th>
                 <th class="w-1"></th>
                 <th class="w-1"></th>
             </tr>
         </thead>

         <tbody id="tbody-preguntas-{{$request->_sector}}-{{$request->_seccion}}">
             @include('main.preguntas.item-preguntas')
         </tbody>
     </table>
<br>

<div class="d-flex justify-content-center">
    <nav aria-label="Page navigation example">
        <ul class="pagination">


                @if($actual > 1)
                    <li class="page-item"><button class="page-link active" onclick="setDataPreguntas( '{{ route('preguntas-sector') }}', {{$seccion}}, {{$sector}}, '{{ $nombreDiv }}', '{{ ($actual - 1) }}', false )"> Anterior </button></li>
                @endif

                <li class="page-item"><label class="page-link " href="#"> {{ $actual }} </label></li>
                <li class="page-item"><label class="page-link" href="#">  de  </label></li>
                <li class="page-item"><label class="page-link" href="#"> {{ $numeroPaginas }} </label></li>

                @if($actual < $numeroPaginas )
                    <li class="page-item" ><button class="page-link" onclick="setDataPreguntas( '{{ route('preguntas-sector') }}', {{$seccion}}, {{$sector}}, '{{ $nombreDiv }}', '{{ ($actual + 1) }}', false )"> Siguiente </button></li>
                @endif
        </ul>
    </nav>
</div>
     {{-- {{ $sector->subCategoria->links() }} --}}

 </div>
 @endif
