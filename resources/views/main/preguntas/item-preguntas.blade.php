@foreach ($lstPreguntas as $key => $pregunta)
    <tr id="pregunta-{{$pregunta->idPregunta}}">
        <td>{{ $pregunta->idPregunta }}</td>
        <td class="text-muted">{{ $pregunta->titulo }} </td>
        <td class="text-muted">{{ $pregunta->nombreTipoEntrada }}</td>
        <td class="text-muted">{{ $pregunta->longitud }}</td>
        {{-- <td>{{$pregunta->idDepende}}</td> --}}
        <td class="text-muted">{{ $pregunta->categorizacion }}</td>
        <td class="text-muted">{{ $pregunta->orden }}</td>
        <td class="text-muted">{{ $pregunta->ayuda }}</td>
        <td class="text-muted">
            @if ($pregunta->activa == 0)
                <span class="badge bg-danger">Inactivo</span>
            @else
                <span class="badge bg-success">Activo</span>
            @endif
        </td>
        <td>
            @if ($pregunta->hijos > 0)
                <a onclick="abrirModal('{{ route('preguntas.show', $pregunta->idPregunta) }}')" class="btn"
                    data-toggle='tooltip' title="Preguntas hijas"> <i class="text-secondary fas fa-stream"></i></a>
            @else
                <p></p>
            @endif
        </td>
        <td>
            <a onclick="MakeRequestData('{{ route('preguntas.detalle', $pregunta->idPregunta) }}', '#modal-content', true, '#modal-used')"
                class="btn" data-toggle='tooltip' title="Detalle"> <i class="text-info fas fa-file-alt"></i></a>
        </td>
    </tr>
@endforeach
