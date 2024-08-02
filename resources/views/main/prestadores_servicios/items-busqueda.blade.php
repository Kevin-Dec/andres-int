
        @foreach ($items as $item)
            <tr>
               <td>{{$item->id}}</td>
               <td>{{$item->NOMBRE}}</td>
               <td>{{$item->GRADO_ACADEMICO}}</td>
               <td><button onclick="AppendDataRequest( '{{ route('cambiar-prestador') }}','POST', '', '.nombrePrestador', 1, 'Item/{{$item->id}}','Nombre/{{$item->NOMBRE}}')"
                class="btn btn-outline-primary" type="button"><i class="fa fa-plus"></i></button></td>
            </tr>
        @endforeach