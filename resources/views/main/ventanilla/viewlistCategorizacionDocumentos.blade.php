@php $Contador = 0; @endphp
@foreach($proyectos as $proyecto)
    @php $Contador++; @endphp

    <tr>

        <td class="text-wrap" style="width: 300px;">
            <span id="Item{{$Contador}}-ID">{{ $proyecto->PROY_INICIALIDENTIFICADOR }}{{$proyecto->PROY_IDENTIFICADOR}}-{{$proyecto->PROY_ANIOIDENTIFICADOR}}</span>
        </td>


        <td class="text-wrap" style="width: 450px;">
            {{ $proyecto->PROY_NOMBRE }}
        </td>


        <td class="text-wrap" style="width: 450px;">
            {{ $proyecto->TITU_NOMBRE }}
        </td>

        {{-- Acciones --}}
        <!-- <td>
            {{-- Puedes personalizar los botones según lo que necesites --}}
            <a class="btn btn-primary" href="{{ route('documentos.proyecto', $proyecto->PROY_ID) }}" title="Ver Detalles">
                <i class="fas fa-eye"></i>
            </a>
        </td> -->
        <td>
            {{-- Botón actualizado para ir a la nueva pantalla de revisión --}}
                <a class="btn btn-primary" href="{{ route('ventanilla.revision.view', $proyecto->PROY_ID) }}" title="Revisar Documentos">
                  <i class="fas fa-file-contract"></i> {{-- Icono cambiado para diferenciar --}}
                </a>
        </td>
    </tr>
@endforeach

@include('helpers.paginador', ['Datos' => $proyectos, 'cols' => 3])
